<?php
namespace App\Http\Controllers;

use App\Models\BloqueioAgenda;
use App\Models\Notificacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BloqueioAgendaController extends Controller
{
    // M�todos para Profissionais
    
    /**
     * Exibe a lista de bloqueios do profissional
     */
    public function index()
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        if (!$profissional) {
            abort(403, 'Acesso negado. Usu�rio n�o � um profissional.');
        }
        
        $bloqueios = BloqueioAgenda::where('profissional_id', $profissional->id)
            ->orderBy('data_solicitacao', 'desc')
            ->paginate(10);
            
        return view('profissional.bloqueios.index', compact('bloqueios'));
    }
    
    /**
     * Exibe o formul�rio para solicitar bloqueio
     */
    public function create()
    {
        return view('profissional.bloqueios.create');
    }
    
    /**
     * Processa a solicita��o de bloqueio
     */
    public function store(Request $request)
    {
        // Valida��o baseada no tipo de bloqueio
        $rules = [
            'tipo_bloqueio' => 'required|in:dia_unico,faixa_datas',
            'motivo' => 'required|string|min:10|max:500'
        ];
        
        $messages = [
            'tipo_bloqueio.required' => 'O tipo de bloqueio � obrigat�rio.',
            'tipo_bloqueio.in' => 'Tipo de bloqueio inv�lido.',
            'motivo.required' => 'O motivo � obrigat�rio.',
            'motivo.min' => 'O motivo deve ter pelo menos 10 caracteres.',
            'motivo.max' => 'O motivo n�o pode exceder 500 caracteres.'
        ];
        
        if ($request->tipo_bloqueio === 'dia_unico') {
            $rules['data_bloqueio'] = 'required|date|after:today';
            $messages = array_merge($messages, [
                'data_bloqueio.required' => 'A data do bloqueio � obrigat�ria.',
                'data_bloqueio.date' => 'A data deve ser v�lida.',
                'data_bloqueio.after' => 'A data deve ser posterior a hoje.'
            ]);
        } else {
            $rules['data_inicio'] = 'required|date|after:today';
            $rules['data_fim'] = 'required|date|after:data_inicio';
            $messages = array_merge($messages, [
                'data_inicio.required' => 'A data de in�cio � obrigat�ria.',
                'data_inicio.date' => 'A data de in�cio deve ser v�lida.',
                'data_inicio.after' => 'A data de in�cio deve ser posterior a hoje.',
                'data_fim.required' => 'A data de fim � obrigat�ria.',
                'data_fim.date' => 'A data de fim deve ser v�lida.',
                'data_fim.after' => 'A data de fim deve ser posterior � data de in�cio.'
            ]);
        }
        
        $request->validate($rules, $messages);
        
        $user = Auth::user();
        $profissional = $user->profissional;
        
        if (!$profissional) {
            abort(403, 'Acesso negado. Usu�rio n�o � um profissional.');
        }
        
        // Verifica se j� existe conflito com outras solicita��es
        if ($request->tipo_bloqueio === 'dia_unico') {
            $existeConflito = BloqueioAgenda::existeConflito($profissional->id, $request->data_bloqueio);
            if ($existeConflito) {
                return back()->withErrors([
                    'data_bloqueio' => 'J� existe uma solicita��o que conflita com esta data.'
                ]);
            }
        } else {
            $existeConflito = BloqueioAgenda::existeConflito($profissional->id, $request->data_inicio, $request->data_fim);
            if ($existeConflito) {
                return back()->withErrors([
                    'data_inicio' => 'J� existe uma solicita��o que conflita com este per�odo.',
                    'data_fim' => 'J� existe uma solicita��o que conflita com este per�odo.'
                ]);
            }
        }
        
        DB::transaction(function () use ($request, $profissional) {
            // Cria a solicita��o de bloqueio
            $dadosBloqueio = [
                'profissional_id' => $profissional->id,
                'motivo' => $request->motivo,
                'data_solicitacao' => now(),
                'status' => 'pendente'
            ];
            
            if ($request->tipo_bloqueio === 'dia_unico') {
                $dadosBloqueio['data_bloqueio'] = $request->data_bloqueio;
            } else {
                $dadosBloqueio['data_inicio'] = $request->data_inicio;
                $dadosBloqueio['data_fim'] = $request->data_fim;
            }
            
            $bloqueio = BloqueioAgenda::create($dadosBloqueio);
            
            // Cria notifica��o para todos os administradores
            $administradores = \App\Models\Administrador::all();
            
            foreach ($administradores as $admin) {
                Notificacao::create([
                    'user_id' => $admin->user_id,
                    'titulo' => 'Nova Solicita��o de Bloqueio de Agenda',
                    'mensagem' => "O profissional {$profissional->nome} solicitou bloqueio para o dia " . 
                                 Carbon::parse($request->data_bloqueio)->format('d/m/Y') . 
                                 ". Motivo: {$request->motivo}",
                    'tipo' => 'info',
                    'url' => route('admin.bloqueios.show', $bloqueio->id),
                    'lida' => false
                ]);
            }
        });
        
        $mensagem = $request->tipo_bloqueio === 'dia_unico' 
            ? 'Solicita��o de bloqueio para o dia ' . \Carbon\Carbon::parse($request->data_bloqueio)->format('d/m/Y') . ' enviada com sucesso!'
            : 'Solicita��o de bloqueio para o per�odo de ' . \Carbon\Carbon::parse($request->data_inicio)->format('d/m/Y') . ' a ' . \Carbon\Carbon::parse($request->data_fim)->format('d/m/Y') . ' enviada com sucesso!';
            
        return redirect()->route('profissional.bloqueios.index')
            ->with('success', $mensagem . ' Aguarde a aprova��o do administrador.');
    }
    
    /**
     * Exibe detalhes de uma solicita��o espec�fica
     */
    public function show($id)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        if (!$profissional) {
            abort(403, 'Acesso negado. Usu�rio n�o � um profissional.');
        }
        
        $bloqueio = BloqueioAgenda::where('id', $id)
            ->where('profissional_id', $profissional->id)
            ->with('administrador')
            ->firstOrFail();
            
        return view('profissional.bloqueios.show', compact('bloqueio'));
    }
    
    /**
     * Cancela uma solicita��o de bloqueio (apenas se estiver pendente)
     */
    public function cancelar($id)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        if (!$profissional) {
            abort(403, 'Acesso negado. Usu�rio n�o � um profissional.');
        }
        
        $bloqueio = BloqueioAgenda::where('id', $id)
            ->where('profissional_id', $profissional->id)
            ->firstOrFail();
            
        // S� permite cancelar se estiver pendente
        if ($bloqueio->status !== 'pendente') {
            return back()->withErrors([
                'error' => 'N�o � poss�vel cancelar esta solicita��o. Status atual: ' . $bloqueio->getStatusFormatado()
            ]);
        }
        
        DB::transaction(function () use ($bloqueio) {
            // Atualiza o status para cancelado
            $bloqueio->update([
                'status' => 'cancelado',
                'data_resposta' => now(),
                'observacoes_admin' => 'Cancelado pelo pr�prio profissional'
            ]);
            
            // Notifica os administradores sobre o cancelamento
            $administradores = \App\Models\Administrador::all();
            
            foreach ($administradores as $admin) {
                Notificacao::create([
                    'user_id' => $admin->user_id,
                    'titulo' => 'Solicita��o de Bloqueio Cancelada',
                    'mensagem' => "O profissional {$bloqueio->profissional->nome} cancelou a solicita��o de bloqueio para o dia " . 
                                 $bloqueio->data_bloqueio->format('d/m/Y') . ".",
                    'tipo' => 'warning',
                    'url' => route('admin.bloqueios.show', $bloqueio->id),
                    'lida' => false
                ]);
            }
        });
        
        return redirect()->route('profissional.bloqueios.index')
            ->with('success', 'Solicita��o cancelada com sucesso!');
    }
    
    // M�todos para Administradores
    
    /**
     * Lista todas as solicita��es para administradores
     */
    public function adminIndex(Request $request)
    {
        $query = BloqueioAgenda::with('Profissional', 'administrador')
            ->orderBy('data_solicitacao', 'desc');
            
        // Filtros
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('data_inicio')) {
            $query->where('data_bloqueio', '>=', $request->data_inicio);
        }
        
        if ($request->filled('data_fim')) {
            $query->where('data_bloqueio', '<=', $request->data_fim);
        }
        
        $bloqueios = $query->paginate(15);
        
        // Calcular estat�sticas
        $estatisticas = [
            'total' => BloqueioAgenda::count(),
            'pendentes' => BloqueioAgenda::where('status', 'pendente')->count(),
            'aprovados' => BloqueioAgenda::where('status', 'aprovado')->count(),
            'negados' => BloqueioAgenda::where('status', 'negado')->count(),
        ];
        
        return view('admin.bloqueios.index', compact('bloqueios', 'estatisticas'));
    }
    
    /**
     * Exibe detalhes para aprova��o/nega��o
     */
    public function adminShow($id)
    {
        $bloqueio = BloqueioAgenda::with('Profissional', 'administrador')
            ->findOrFail($id);
            
        return view('admin.bloqueios.show', compact('bloqueio'));
    }
    
    /**
     * Aprova uma solicita��o de bloqueio
     */
    public function aprovar(Request $request, $id)
    {
        $request->validate([
            'observacoes_admin' => 'nullable|string|max:500'
        ]);
        
        $admin = Auth::guard('admin')->user();
        $bloqueio = BloqueioAgenda::with('Profissional')->findOrFail($id);
        
        if (!$bloqueio->isPendente()) {
            return back()->withErrors(['error' => 'Esta solicita��o j� foi processada.']);
        }
        
        DB::transaction(function () use ($bloqueio, $admin, $request) {
            // Atualiza o bloqueio
            $bloqueio->update([
                'status' => 'aprovado',
                'administrador_id' => $admin->id,
                'observacoes_admin' => $request->observacoes_admin,
                'data_resposta' => now()
            ]);
            
            // Notifica o profissional
            Notificacao::create([
                'user_id' => $bloqueio->profissional->user_id,
                'titulo' => 'Bloqueio de Agenda Aprovado',
                'mensagem' => "Sua solicita��o de bloqueio para o dia " . 
                             $bloqueio->data_bloqueio->format('d/m/Y') . 
                             " foi aprovada pelo administrador {$admin->nome}." .
                             ($request->observacoes_admin ? " Observa��es: {$request->observacoes_admin}" : ''),
                'tipo' => 'success',
                'url' => route('profissional.bloqueios.show', $bloqueio->id),
                'lida' => false
            ]);
        });
        
        return redirect()->route('admin.bloqueios.index')
            ->with('success', 'Solicita��o aprovada com sucesso!');
    }
    
    /**
     * Nega uma solicita��o de bloqueio
     */
    public function negar(Request $request, $id)
    {
        $request->validate([
            'observacoes_admin' => 'required|string|min:10|max:500'
        ], [
            'observacoes_admin.required' => '� obrigat�rio informar o motivo da nega��o.',
            'observacoes_admin.min' => 'O motivo deve ter pelo menos 10 caracteres.',
            'observacoes_admin.max' => 'O motivo n�o pode exceder 500 caracteres.'
        ]);
        
        $admin = Auth::guard('admin')->user();
        $bloqueio = BloqueioAgenda::with('Profissional')->findOrFail($id);
        
        if (!$bloqueio->isPendente()) {
            return back()->withErrors(['error' => 'Esta solicita��o j� foi processada.']);
        }
        
        DB::transaction(function () use ($bloqueio, $admin, $request) {
            // Atualiza o bloqueio
            $bloqueio->update([
                'status' => 'negado',
                'administrador_id' => $admin->id,
                'observacoes_admin' => $request->observacoes_admin,
                'data_resposta' => now()
            ]);
            
            // Notifica o profissional
            Notificacao::create([
                'user_id' => $bloqueio->profissional->user_id,
                'titulo' => 'Bloqueio de Agenda Negado',
                'mensagem' => "Sua solicita��o de bloqueio para o dia " . 
                             $bloqueio->data_bloqueio->format('d/m/Y') . 
                             " foi negada pelo administrador {$admin->nome}." .
                             " Motivo: {$request->observacoes_admin}",
                'tipo' => 'error',
                'url' => route('profissional.bloqueios.show', $bloqueio->id),
                'lida' => false
            ]);
        });
        
        return redirect()->route('admin.bloqueios.index')
            ->with('success', 'Solicita��o negada.');
    }
    
    /**
     * API para verificar se uma data est� bloqueada
     */
    public function verificarBloqueio(Request $request)
    {
        $request->validate([
            'profissional_id' => 'required|exists:profissionais,id',
            'data' => 'required|date'
        ]);
        
        $bloqueado = BloqueioAgenda::existeBloqueioAprovado(
            $request->profissional_id, 
            $request->data
        );
        
        return response()->json([
            'bloqueado' => $bloqueado
        ]);
    }
    
    /**
     * Relat�rio de bloqueios
     */
    public function relatorio(Request $request)
    {
        $query = BloqueioAgenda::with('Profissional', 'administrador');
        
        if ($request->filled('data_inicio')) {
            $query->where('data_solicitacao', '>=', $request->data_inicio);
        }
        
        if ($request->filled('data_fim')) {
            $query->where('data_solicitacao', '<=', $request->data_fim);
        }
        
        $bloqueios = $query->orderBy('data_solicitacao', 'desc')->get();
        
        // Buscar todos os profissionais para o filtro
        $profissionais = \App\Models\Profissional::with('user')->orderBy('created_at', 'desc')->get();
        
        // Calcular top profissionais com mais solicita��es
        $topProfissionais = $bloqueios->groupBy('profissional_id')
            ->map(function ($bloqueiosProfissional) {
                $profissional = $bloqueiosProfissional->first()->profissional;
                $total = $bloqueiosProfissional->count();
                $aprovados = $bloqueiosProfissional->where('status', 'aprovado')->count();
                $negados = $bloqueiosProfissional->where('status', 'negado')->count();
                $taxaAprovacao = $total > 0 ? round(($aprovados / $total) * 100, 1) : 0;
                
                return (object) [
                    'id' => $profissional->id,
                    'nome' => $profissional->user->name,
                    'email' => $profissional->user->email,
                    'especialidade' => $profissional->especialidade,
                    'total_bloqueios' => $total,
                    'bloqueios_aprovados' => $aprovados,
                    'bloqueios_negados' => $negados,
                    'taxa_aprovacao' => $taxaAprovacao
                ];
            })
            ->sortByDesc('total_bloqueios')
            ->take(10);
        
        $estatisticas = [
            'total' => $bloqueios->count(),
            'pendentes' => $bloqueios->where('status', 'pendente')->count(),
            'aprovados' => $bloqueios->where('status', 'aprovado')->count(),
            'negados' => $bloqueios->where('status', 'negado')->count(),
        ];
        
        return view('admin.bloqueios.relatorio', compact('bloqueios', 'estatisticas', 'profissionais', 'topProfissionais'));
    }
}

