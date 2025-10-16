<?php
namespace App\Http\Controllers;

use App\Models\Notificacao;
use App\Models\User;
use App\Notifications\NotificacaoSistemaEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class NotificacaoController extends Controller
{
    /**
     * Exibir lista de notificações do usuário autenticado
     */
    public function index(Request $request)
    {
        $query = Notificacao::doUsuario(Auth::id())
            ->orderBy('created_at', 'desc');

        // Filtrar por status se especificado
        if ($request->has('status')) {
            if ($request->status === 'nao_lidas') {
                $query->naoLidas();
            } elseif ($request->status === 'lidas') {
                $query->lidas();
            }
        }

        // Filtrar por tipo se especificado
        if ($request->has('tipo') && $request->tipo !== 'todos') {
            $query->porTipo($request->tipo);
        }

        $notificacoes = $query->paginate(15);
        
        // Contar notificações não lidas
        $naoLidas = Notificacao::doUsuario(Auth::id())->naoLidas()->count();

        return view('shared.notificacoes', compact('notificacoes', 'naoLidas'));
    }

    /**
     * Marcar notificação como lida
     */
    public function marcarComoLida($id)
    {
        $notificacao = Notificacao::doUsuario(Auth::id())->findOrFail($id);
        $notificacao->marcarComoLida();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Notificação marcada como lida'
            ]);
        }

        return redirect()->back()->with('success', 'Notificação marcada como lida');
    }

    /**
     * Marcar notificação como não lida
     */
    public function marcarComoNaoLida($id)
    {
        $notificacao = Notificacao::doUsuario(Auth::id())->findOrFail($id);
        $notificacao->marcarComoNaoLida();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Notificação marcada como não lida'
            ]);
        }

        return redirect()->back()->with('success', 'Notificação marcada como não lida');
    }

    /**
     * Marcar todas as notificações como lidas
     */
    public function marcarTodasComoLidas()
    {
        Notificacao::doUsuario(Auth::id())
            ->naoLidas()
            ->update(['lida' => true]);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Todas as notificações foram marcadas como lidas'
            ]);
        }

        return redirect()->back()->with('success', 'Todas as notificações foram marcadas como lidas');
    }

    /**
     * Excluir notificação
     */
    public function destroy($id)
    {
        try {
            $notificacao = Notificacao::doUsuario(Auth::id())->findOrFail($id);
            $notificacao->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Notificação excluída com sucesso'
                ]);
            }

            return redirect()->back()->with('success', 'Notificação excluída com sucesso');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao excluir notificação: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Erro ao excluir notificação');
        }
    }

    /**
     * Obter contagem de notificações não lidas (para AJAX)
     */
    public function contarNaoLidas()
    {
        $count = Notificacao::doUsuario(Auth::id())->naoLidas()->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Obter notificações recentes (para dropdown)
     */
    public function recentes()
    {
        $notificacoes = Notificacao::doUsuario(Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $naoLidas = Notificacao::doUsuario(Auth::id())->naoLidas()->count();

        return response()->json([
            'notificacoes' => $notificacoes,
            'nao_lidas' => $naoLidas
        ]);
    }

    /**
     * Criar nova notificação (método auxiliar)
     */
    public static function criarNotificacao($userId, $titulo, $mensagem, $tipo = 'info', $url = null, $dadosExtras = null)
    {
        // Criar notificação no banco de dados
        $notificacao = Notificacao::create([
            'user_id' => $userId,
            'titulo' => $titulo,
            'mensagem' => $mensagem,
            'tipo' => $tipo,
            'url' => $url,
            'dados_extras' => $dadosExtras,
        ]);

        // Enviar email para o usuário
        try {
            $user = User::find($userId);
            if ($user && $user->email) {
                $user->notify(new NotificacaoSistemaEmail($titulo, $mensagem, $tipo, $url));
            }
        } catch (\Exception $e) {
            // Log do erro mas não falha a criação da notificação
            \Log::error('Erro ao enviar email de notificação: ' . $e->getMessage());
        }

        return $notificacao;
    }
}
