<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ChatAnexo;
use App\Models\Consulta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ChatAnexoController extends Controller
{
    /**
     * Lista os anexos de uma consulta
     */
    public function index(Request $request, $consultaId): JsonResponse
    {
        $consulta = Consulta::findOrFail($consultaId);
        
        // Verificar se o usuário tem acesso à consulta
        if (!$this->podeAcessarConsulta($consulta)) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }
        
        $anexos = ChatAnexo::where('consulta_id', $consultaId)
            ->with('remetente:id,name')
            ->orderBy('enviado_em', 'asc')
            ->get();
        
        // Marcar anexos como visualizados pelo profissional
        if (Auth::user()->hasRole('profissional')) {
            ChatAnexo::where('consulta_id', $consultaId)
                ->where('visualizado_profissional', false)
                ->update(['visualizado_profissional' => true]);
        }
        
        return response()->json([
            'success' => true,
            'anexos' => $anexos->map(function ($anexo) {
                return [
                    'id' => $anexo->id,
                    'nome_original' => $anexo->nome_original,
                    'tipo_arquivo' => $anexo->tipo_arquivo,
                    'mime_type' => $anexo->mime_type,
                    'tamanho_formatado' => $anexo->tamanho_formatado,
                    'descricao' => $anexo->descricao,
                    'enviado_em' => $anexo->enviado_em->toISOString(),
                    'created_at' => $anexo->enviado_em->toISOString(),
                    'remetente' => $anexo->remetente->name,
                    'tipo_remetente' => $anexo->tipo_remetente,
                    'icone' => $anexo->icone,
                    'is_image' => $anexo->isImage(),
                    'url_download' => route('chat-anexos.download', $anexo->id),
                    'url_preview' => $anexo->isImage() ? $anexo->url_arquivo : null,
                ];
            })
        ]);
    }
    
    /**
     * Upload de um novo anexo
     */
    public function store(Request $request, $consultaId): JsonResponse
    {
        $consulta = Consulta::findOrFail($consultaId);
        
        // Verificar se o usuário tem acesso à consulta
        if (!$this->podeAcessarConsulta($consulta)) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'arquivo' => 'required|file|max:10240', // 10MB máximo
            'descricao' => 'nullable|string|max:500',
        ], [
            'arquivo.required' => 'Arquivo é obrigatório',
            'arquivo.file' => 'Deve ser um arquivo válido',
            'arquivo.max' => 'Arquivo deve ter no máximo 10MB',
            'descricao.max' => 'Descrição deve ter no máximo 500 caracteres',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $arquivo = $request->file('arquivo');
        $nomeOriginal = $arquivo->getClientOriginalName();
        $extensao = $arquivo->getClientOriginalExtension();
        $mimeType = $arquivo->getMimeType();
        $tamanho = $arquivo->getSize();
        
        // Gerar nome único para o arquivo
        $nomeArquivo = Str::uuid() . '.' . $extensao;
        
        // Salvar arquivo
        $caminhoArquivo = $arquivo->storeAs('chat-anexos/' . $consultaId, $nomeArquivo, 'public');
        
        // Criar registro no banco
        $anexo = ChatAnexo::create([
            'consulta_id' => $consultaId,
            'remetente_id' => Auth::id(),
            'tipo_remetente' => Auth::user()->hasRole('profissional') ? 'profissional' : 'paciente',
            'nome_arquivo' => $nomeArquivo,
            'nome_original' => $nomeOriginal,
            'caminho_arquivo' => $caminhoArquivo,
            'tipo_arquivo' => $extensao,
            'mime_type' => $mimeType,
            'tamanho_arquivo' => $tamanho,
            'descricao' => $request->input('descricao'),
            'visualizado_paciente' => Auth::user()->hasRole('paciente'),
            'visualizado_profissional' => Auth::user()->hasRole('profissional'),
            'enviado_em' => now(),
        ]);
        
        $anexo->load('remetente:id,name');
        
        return response()->json([
            'success' => true,
            'message' => 'Anexo enviado com sucesso',
            'anexo' => [
                'id' => $anexo->id,
                'nome_original' => $anexo->nome_original,
                'tipo_arquivo' => $anexo->tipo_arquivo,
                'mime_type' => $anexo->mime_type,
                'tamanho_formatado' => $anexo->tamanho_formatado,
                'descricao' => $anexo->descricao,
                'enviado_em' => $anexo->enviado_em->format('d/m/Y H:i'),
                'remetente' => $anexo->remetente->name,
                'tipo_remetente' => $anexo->tipo_remetente,
                'icone' => $anexo->icone,
                'is_image' => $anexo->isImage(),
                'url_download' => route('chat-anexos.download', $anexo->id),
                'url_preview' => $anexo->isImage() ? $anexo->url_arquivo : null,
            ]
        ], 201);
    }
    
    /**
     * Download de um anexo
     */
    public function download($anexoId): BinaryFileResponse
    {
        $anexo = ChatAnexo::findOrFail($anexoId);
        
        // Verificar se o usuário tem acesso à consulta
        if (!$this->podeAcessarConsulta($anexo->consulta)) {
            abort(403, 'Acesso negado');
        }
        
        // Marcar como visualizado
        $tipoUsuario = Auth::user()->hasRole('profissional') ? 'profissional' : 'paciente';
        $anexo->marcarComoVisualizado($tipoUsuario);
        
        if (!Storage::disk('public')->exists($anexo->caminho_arquivo)) {
            abort(404, 'Arquivo não encontrado');
        }
        
        return response()->download(
            Storage::disk('public')->path($anexo->caminho_arquivo),
            $anexo->nome_original
        );
    }
    
    /**
     * Excluir um anexo
     */
    public function destroy($anexoId): JsonResponse
    {
        $anexo = ChatAnexo::findOrFail($anexoId);
        
        // Verificar se o usuário tem acesso à consulta
        if (!$this->podeAcessarConsulta($anexo->consulta)) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }
        
        // Verificar se é o remetente do anexo
        if ($anexo->remetente_id !== Auth::id()) {
            return response()->json(['error' => 'Você só pode excluir seus próprios anexos'], 403);
        }
        
        // Excluir arquivo do storage
        if (Storage::disk('public')->exists($anexo->caminho_arquivo)) {
            Storage::disk('public')->delete($anexo->caminho_arquivo);
        }
        
        // Excluir registro do banco
        $anexo->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Anexo excluído com sucesso'
        ]);
    }

    /**
     * Visualizar anexo
     */
    public function view(ChatAnexo $anexo): JsonResponse
    {
        // Verificar se o usuário pode acessar a consulta
        if (!$this->podeAcessarConsulta($anexo->consulta)) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }

        // Marcar como visualizado se não for o remetente
        if ($anexo->remetente_id !== Auth::id()) {
            $anexo->update(['visualizado_em' => now()]);
        }

        // Gerar URL absoluta para o arquivo
        $urlArquivo = asset('storage/' . str_replace('public/', '', $anexo->caminho_arquivo));

        // Determinar categoria do tipo de arquivo
        $tipoCategoria = 'document'; // padrão
        if ($anexo->isImage()) {
            $tipoCategoria = 'image';
        } elseif ($anexo->isVideo()) {
            $tipoCategoria = 'video';
        } elseif ($anexo->isAudio()) {
            $tipoCategoria = 'audio';
        } elseif ($anexo->isDocument()) {
            $tipoCategoria = 'document';
        }

        return response()->json([
            'id' => $anexo->id,
            'nome_original' => $anexo->nome_original,
            'tipo_arquivo' => $tipoCategoria,
            'extensao_arquivo' => $anexo->tipo_arquivo,
            'tamanho_formatado' => $anexo->tamanho_formatado,
            'url_arquivo' => $urlArquivo,
            'descricao' => $anexo->descricao,
            'enviado_em' => $anexo->created_at->toISOString(),
            'remetente' => $anexo->remetente->name,
            'tipo_remetente' => $anexo->tipo_remetente,
        ]);
    }
    
    /**
     * Verificar se o usuário pode acessar a consulta
     */
    private function podeAcessarConsulta(Consulta $consulta): bool
    {
        $user = Auth::user();
        
        if ($user->hasRole('profissional')) {
            // Verificar se o user_id do profissional corresponde ao usuário logado
            return $consulta->profissional && $consulta->profissional->user_id === $user->id;
        }
        
        if ($user->hasRole('paciente')) {
            // Verificar se o user_id do paciente corresponde ao usuário logado
            return $consulta->paciente && $consulta->paciente->user_id === $user->id;
        }
        
        return false;
    }
    
    /**
     * Lista os anexos de uma consulta para pacientes
     */
    public function indexPaciente(Request $request, $consultaId): JsonResponse
    {
        $consulta = Consulta::findOrFail($consultaId);
        
        // Verificar se o paciente tem acesso à consulta
        if (!$this->podeAcessarConsulta($consulta)) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }
        
        $anexos = ChatAnexo::where('consulta_id', $consultaId)
            ->with('remetente:id,name')
            ->orderBy('enviado_em', 'asc')
            ->get();
        
        // Marcar anexos como visualizados pelo paciente
        ChatAnexo::where('consulta_id', $consultaId)
            ->where('visualizado_paciente', false)
            ->update(['visualizado_paciente' => true]);
        
        return response()->json([
            'success' => true,
            'anexos' => $anexos->map(function ($anexo) {
                return [
                    'id' => $anexo->id,
                    'nome_original' => $anexo->nome_original,
                    'tipo_arquivo' => $anexo->tipo_arquivo,
                    'mime_type' => $anexo->mime_type,
                    'tamanho_formatado' => $anexo->tamanho_formatado,
                    'descricao' => $anexo->descricao,
                    'enviado_em' => $anexo->enviado_em->toISOString(),
                    'created_at' => $anexo->enviado_em->toISOString(),
                    'remetente' => $anexo->remetente->name,
                    'tipo_remetente' => $anexo->tipo_remetente,
                    'icone' => $anexo->icone,
                    'is_image' => $anexo->isImage(),
                    'url_download' => route('paciente.chat-anexos.download', $anexo->id),
                    'url_preview' => $anexo->isImage() ? $anexo->url_arquivo : null,
                ];
            })
        ]);
    }
    
    /**
     * Upload de um novo anexo para pacientes
     */
    public function storePaciente(Request $request, $consultaId): JsonResponse
    {
        $consulta = Consulta::findOrFail($consultaId);
        
        // Verificar se o paciente tem acesso à consulta
        if (!$this->podeAcessarConsulta($consulta)) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'arquivo' => 'required|file|max:10240', // 10MB máximo
            'descricao' => 'nullable|string|max:500',
        ], [
            'arquivo.required' => 'Arquivo é obrigatório',
            'arquivo.file' => 'Deve ser um arquivo válido',
            'arquivo.max' => 'Arquivo deve ter no máximo 10MB',
            'descricao.max' => 'Descrição deve ter no máximo 500 caracteres',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $arquivo = $request->file('arquivo');
        $nomeOriginal = $arquivo->getClientOriginalName();
        $extensao = $arquivo->getClientOriginalExtension();
        $mimeType = $arquivo->getMimeType();
        $tamanho = $arquivo->getSize();
        
        // Gerar nome único para o arquivo
        $nomeArquivo = Str::uuid() . '.' . $extensao;
        
        // Salvar arquivo
        $caminhoArquivo = $arquivo->storeAs('chat-anexos/' . $consultaId, $nomeArquivo, 'public');
        
        // Criar registro no banco
        $anexo = ChatAnexo::create([
            'consulta_id' => $consultaId,
            'remetente_id' => Auth::id(),
            'tipo_remetente' => 'paciente',
            'nome_arquivo' => $nomeArquivo,
            'nome_original' => $nomeOriginal,
            'caminho_arquivo' => $caminhoArquivo,
            'tipo_arquivo' => $extensao,
            'mime_type' => $mimeType,
            'tamanho_arquivo' => $tamanho,
            'descricao' => $request->input('descricao'),
            'visualizado_paciente' => true,
            'visualizado_profissional' => false,
            'enviado_em' => now(),
        ]);
        
        $anexo->load('remetente:id,name');
        
        return response()->json([
            'success' => true,
            'message' => 'Anexo enviado com sucesso',
            'anexo' => [
                'id' => $anexo->id,
                'nome_original' => $anexo->nome_original,
                'tipo_arquivo' => $anexo->tipo_arquivo,
                'mime_type' => $anexo->mime_type,
                'tamanho_formatado' => $anexo->tamanho_formatado,
                'descricao' => $anexo->descricao,
                'enviado_em' => $anexo->enviado_em->format('d/m/Y H:i'),
                'remetente' => $anexo->remetente->name,
                'tipo_remetente' => $anexo->tipo_remetente,
                'icone' => $anexo->icone,
                'is_image' => $anexo->isImage(),
                'url_download' => route('paciente.chat-anexos.download', $anexo->id),
                'url_preview' => $anexo->isImage() ? $anexo->url_arquivo : null,
            ]
        ], 201);
    }
    
    /**
     * Download de um anexo para pacientes
     */
    public function downloadPaciente($anexoId): BinaryFileResponse
    {
        $anexo = ChatAnexo::findOrFail($anexoId);
        
        // Verificar se o paciente tem acesso à consulta
        if (!$this->podeAcessarConsulta($anexo->consulta)) {
            abort(403, 'Acesso negado');
        }
        
        // Marcar como visualizado pelo paciente
        $anexo->update(['visualizado_paciente' => true]);
        
        if (!Storage::disk('public')->exists($anexo->caminho_arquivo)) {
            abort(404, 'Arquivo não encontrado');
        }
        
        return response()->download(
            Storage::disk('public')->path($anexo->caminho_arquivo),
            $anexo->nome_original
        );
    }
    
    /**
     * Excluir um anexo para pacientes
     */
    public function destroyPaciente($anexoId): JsonResponse
    {
        $anexo = ChatAnexo::findOrFail($anexoId);
        
        // Verificar se o paciente tem acesso à consulta
        if (!$this->podeAcessarConsulta($anexo->consulta)) {
            return response()->json(['error' => 'Acesso negado'], 403);
        }
        
        // Verificar se é o remetente do anexo
        if ($anexo->remetente_id !== Auth::id()) {
            return response()->json(['error' => 'Você só pode excluir seus próprios anexos'], 403);
        }
        
        // Excluir arquivo do storage
        if (Storage::disk('public')->exists($anexo->caminho_arquivo)) {
            Storage::disk('public')->delete($anexo->caminho_arquivo);
        }
        
        // Excluir registro do banco
        $anexo->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Anexo excluído com sucesso'
        ]);
    }
}
