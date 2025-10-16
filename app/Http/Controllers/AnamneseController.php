<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\Anamnese;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;


class AnamneseController extends Controller
{
    /**
     * Exibe o formul�rio de pr�-consulta (anamnese)
     */
    public function preConsulta(Consulta $consulta)
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        // Carregar a consulta com os relacionamentos necess�rios
        $consulta->load(['paciente.user', 'profissional.user', 'especialidade']);
        
        // Verificar se o usu�rio � paciente e tem permiss�o para esta consulta
        if (!$paciente || $paciente->id !== $consulta->paciente_id) {
            abort(403, 'Acesso negado.');
        }
        
        // Verificar se a consulta est� agendada ou confirmada
        if (!in_array($consulta->status, ['agendada', 'confirmada'])) {
            return redirect()->route('paciente.consultas.historico')
                ->with('error', 'Esta consulta n�o est� dispon�vel para pr�-consulta.');
        }
        
        // Buscar ou criar anamnese (permitir edi��o mesmo se j� preenchida)
        $anamnese = $consulta->getOrCreateAnamnese();
        
        // Carregar anexos existentes se houver
        $anexosExistentes = $anamnese->anexos_imagens ?? [];
        
        return view('paciente.consultas.pre-consulta', compact('consulta', 'anamnese', 'anexosExistentes'));
    }
    
    /**
     * Processa o formul�rio de anamnese
     */
    public function salvarAnamnese(Request $request, Consulta $consulta)
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        // Verificar permissões
        if (!$paciente || $paciente->id !== $consulta->paciente_id) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se é uma atualização (anamnese já existe e foi preenchida)
        $anamnese = $consulta->anamnese;
        $isAtualizacao = $anamnese && $anamnese->preenchida_em;
        
        // Debug: Log dos dados recebidos
        Log::info('Dados recebidos no formul�rio:', $request->all());
        Log::info('Anexos recebidos:', ['tem_anexos' => $request->hasFile('anexos')]);
        if ($request->has('anexos')) {
            Log::info('Dados dos anexos:', $request->anexos);
        }
        Log::info('Usu�rio autenticado:', ['user_id' => $user->id, 'paciente_id' => $paciente->id ?? 'null']);
        Log::info('Consulta:', ['consulta_id' => $consulta->id, 'paciente_consulta' => $consulta->paciente_id]);
        
        // Teste simples: verificar se chegamos at� aqui
        if (empty($request->all())) {
            Log::error('Nenhum dado foi recebido no request');
            return back()->with('error', 'Nenhum dado foi enviado. Verifique o formul�rio.');
        }
        
        // Valida��o dos dados
        $validator = Validator::make($request->all(), [
            'idade' => 'nullable|integer|min:0|max:150',
            'sexo' => 'nullable|in:masculino,feminino,outro',
            'peso' => 'nullable|numeric|min:1|max:999.99',
            'altura' => 'nullable|numeric|min:0.5|max:250',
            'doencas_cronicas' => 'nullable|string|max:1000',
            'medicamentos_uso' => 'nullable|string|max:1000',
            'alergias' => 'nullable|string|max:500',
            'cirurgias_anteriores' => 'nullable|string|max:1000',
            'fumante' => 'nullable|in:nao,sim,ex-fumante',
            'alcool' => 'nullable|in:nao,social,regular',
            'atividade_fisica' => 'nullable|string|max:1000',
            'pressao_arterial' => 'nullable|string|max:20',
            'frequencia_cardiaca' => 'nullable|integer|min:30|max:300',
            'temperatura' => 'nullable|numeric|min:30|max:45',
            'saturacao_oxigenio' => 'nullable|integer|min:0|max:100',
            'sintomas_principais' => 'nullable|string|max:1000',
            'inicio_sintomas' => 'nullable|string|max:500',
            'intensidade_dor' => 'nullable|integer|min:0|max:10',
            'observacoes' => 'nullable|string|max:2000',
            // Valida��o dos anexos
            'anexos' => 'nullable|array|max:5', // M�ximo 5 anexos
            'anexos.*.titulo' => 'required_with:anexos|string|max:255',
            'anexos.*.arquivo' => 'required_with:anexos|file|image|mimes:jpeg,png,gif|max:2048' // 2MB
        ], [
            'idade.integer' => 'A idade deve ser um n�mero inteiro.',
            'peso.numeric' => 'O peso deve ser um n�mero v�lido.',
            'altura.numeric' => 'A altura deve ser um n�mero v�lido.',
            'frequencia_cardiaca.integer' => 'A frequ�ncia card�aca deve ser um n�mero inteiro.',
            'temperatura.numeric' => 'A temperatura deve ser um n�mero v�lido.',
            'saturacao_oxigenio.integer' => 'A satura��o de oxig�nio deve ser um n�mero inteiro.',
            'intensidade_dor.integer' => 'A intensidade da dor deve ser um n�mero inteiro.',
            'anexos.max' => 'Voc� pode anexar no m�ximo 5 imagens.',
            'anexos.*.titulo.required_with' => 'O t�tulo � obrigat�rio para cada imagem.',
            'anexos.*.titulo.max' => 'O t�tulo n�o pode ter mais de 255 caracteres.',
            'anexos.*.arquivo.required_with' => '� obrigat�rio selecionar um arquivo.',
            'anexos.*.arquivo.file' => 'O anexo deve ser um arquivo v�lido.',
            'anexos.*.arquivo.image' => 'O arquivo deve ser uma imagem.',
            'anexos.*.arquivo.mimes' => 'A imagem deve ser do tipo: JPEG, PNG ou GIF.',
            'anexos.*.arquivo.max' => 'Cada imagem deve ter no m�ximo 2MB.'
        ]);
        
        if ($validator->fails()) {
            Log::error('Falha na valida��o:', $validator->errors()->toArray());
            return back()->withErrors($validator)->withInput();
        }
        
        Log::info('Valida��o passou com sucesso', []);
        
        // Buscar ou criar anamnese
        $anamnese = $consulta->getOrCreateAnamnese();
        
        // Preparar dados para salvar
        $dadosAnamnese = $request->only([
            'idade', 'sexo', 'peso', 'altura',
            'doencas_cronicas', 'medicamentos_uso', 'alergias', 'cirurgias_anteriores',
            'fumante', 'alcool', 'atividade_fisica',
            'pressao_arterial', 'frequencia_cardiaca', 'temperatura', 'saturacao_oxigenio',
            'sintomas_principais', 'inicio_sintomas', 'intensidade_dor', 'observacoes'
        ]);
        
        // Processar anexos de imagens
        $anexosImagens = [];
        if ($request->has('anexos') && is_array($request->anexos)) {
            Log::info('Processando anexos:', ['count' => count($request->anexos)]);
            
            foreach ($request->anexos as $index => $anexo) {
                Log::info("Processando anexo {$index}:", [
                    'titulo' => $anexo['titulo'] ?? 'null',
                    'arquivo_presente' => isset($anexo['arquivo']),
                    'arquivo_valido' => isset($anexo['arquivo']) ? $anexo['arquivo']->isValid() : false
                ]);
                
                if (isset($anexo['titulo']) && isset($anexo['arquivo']) && $anexo['arquivo']->isValid()) {
                    try {
                        // Gerar nome �nico para o arquivo
                        $nomeOriginal = $anexo['arquivo']->getClientOriginalName();
                        $extensao = $anexo['arquivo']->getClientOriginalExtension();
                        $nomeArquivo = time() . '_' . $index . '_' . uniqid() . '.' . $extensao;
                        
                        // Salvar arquivo na pasta storage/app/public/anexos-anamnese
                        $caminhoArquivo = $anexo['arquivo']->storeAs(
                            'anexos-anamnese/' . $consulta->id,
                            $nomeArquivo,
                            'public'
                        );
                        
                        // Adicionar ao array de anexos
                        $anexosImagens[] = [
                            'titulo' => $anexo['titulo'],
                            'nome_original' => $nomeOriginal,
                            'caminho' => $caminhoArquivo,
                            'tamanho' => $anexo['arquivo']->getSize(),
                            'tipo' => $anexo['arquivo']->getMimeType(),
                            'data_upload' => now()->toDateTimeString()
                        ];
                        
                        Log::info("Anexo {$index} salvo com sucesso:", ['caminho' => $caminhoArquivo]);
                    } catch (\Exception $e) {
                        Log::error("Erro ao salvar anexo {$index}:", ['erro' => $e->getMessage()]);
                    }
                }
            }
        }
        
        // Processar anexos existentes
        $anexosExistentes = $anamnese->anexos_imagens ?? [];
        
        // Processar anexos existentes removidos
        if ($request->has('anexos_existentes_removidos')) {
            $anexosRemovidos = $request->input('anexos_existentes_removidos');
            Log::info("Processando remoção de anexos:", ['indices_removidos' => $anexosRemovidos]);
            
            // Ordenar índices em ordem decrescente para evitar problemas de reindexação
            rsort($anexosRemovidos);
            
            foreach ($anexosRemovidos as $indexRemovido) {
                if (isset($anexosExistentes[$indexRemovido])) {
                    $anexoParaRemover = $anexosExistentes[$indexRemovido];
                    
                    // Remover arquivo físico se existir
                    $caminhoArquivo = $anexoParaRemover['caminho'] ?? null;
                    if ($caminhoArquivo && Storage::disk('public')->exists($caminhoArquivo)) {
                        Storage::disk('public')->delete($caminhoArquivo);
                        Log::info("Arquivo removido: {$caminhoArquivo}");
                    }
                    
                    // Remover do array
                    unset($anexosExistentes[$indexRemovido]);
                    Log::info("Anexo removido do índice: {$indexRemovido}");
                }
            }
        }
        
        // Processar anexos existentes modificados (t�tulos)
        if ($request->has('anexos_existentes_modificados')) {
            $anexosModificados = $request->input('anexos_existentes_modificados');
            foreach ($anexosModificados as $index => $novoTitulo) {
                if (isset($anexosExistentes[$index])) {
                    $anexosExistentes[$index]['titulo'] = $novoTitulo;
                }
            }
        }
        
        // Reindexar array para remover gaps dos �ndices
        $anexosExistentes = array_values($anexosExistentes);
        
        // Combinar anexos existentes com novos anexos
        $todosAnexos = array_merge($anexosExistentes, $anexosImagens);
        
        // Adicionar anexos aos dados da anamnese (sempre atualizar, mesmo se vazio)
        $dadosAnamnese['anexos_imagens'] = $todosAnexos;
        
        // Normalizar altura para metros se fornecida
        if (!empty($dadosAnamnese['altura'])) {
            $altura = (float) $dadosAnamnese['altura'];
            // Se o valor for maior que 10, assumimos que est� em cent�metros e convertemos para metros
            if ($altura > 10) {
                $dadosAnamnese['altura'] = $altura / 100;
            } else {
                // Se for menor ou igual a 10, assumimos que j� est� em metros
                $dadosAnamnese['altura'] = $altura;
            }
        }
        
        // Salvar anamnese
        $anamnese->update($dadosAnamnese);
        $anamnese->marcarComoPreenchida();
        
        Log::info('Anamnese salva com sucesso para consulta', ['consulta_id' => $consulta->id]);
        
        // Gerar resumo automático após salvar a anamnese
        $this->gerarResumoAutomatico($consulta, $isAtualizacao);

        $mensagem = $isAtualizacao 
            ? 'Pré-consulta atualizada com sucesso! O resumo foi regenerado automaticamente.'
            : 'Pré-consulta preenchida com sucesso! Agora você pode entrar na videochamada quando chegar o horário da consulta.';

        return redirect()->route('paciente.consultas.historico')
            ->with('success', $mensagem);
    }
    
    /**
     * Exibe a anamnese preenchida (para o profissional)
     */
    public function visualizar(Consulta $consulta)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        // Verificar se o usu�rio � profissional e tem permiss�o para esta consulta
        if (!$profissional || $profissional->id !== $consulta->profissional_id) {
            abort(403, 'Acesso negado.');
        }
        
        // Verificar se existe anamnese
        if (!$consulta->anamnese || !$consulta->anamnese->isPreenchida()) {
            return redirect()->route('profissional.agenda')
                ->with('error', 'O paciente ainda n�o preencheu a anamnese.');
        }
        
        $anamnese = $consulta->anamnese;
        
        return view('profissional.anamnese.visualizar', compact('consulta', 'anamnese'));
    }
    
    /**
     * Salva a anamnese preenchida pelo profissional
     */
    public function salvarAnamneseProfissional(Request $request)
    {
        try {
            $user = Auth::user();
            $profissional = $user->profissional;
            
            if (!$profissional) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usu�rio n�o � um profissional.'
                ], 403);
            }
            
            // Valida��o dos dados
            $validator = Validator::make($request->all(), [
                'consulta_id' => 'required|exists:consultas,id',
                'paciente_id' => 'required|exists:pacientes,id',
                'exame_fisico' => 'nullable|string',
                'hipotese_diagnostica' => 'nullable|string',
                'conduta_medica' => 'nullable|string',
                'pressao_arterial' => 'nullable|string',
                'frequencia_cardiaca' => 'nullable|integer|min:0|max:300',
                'temperatura' => 'nullable|numeric|min:30|max:45',
                'saturacao_oxigenio' => 'nullable|integer|min:0|max:100',
                'observacoes_profissional' => 'nullable|string'
            ]);
            
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dados inv�lidos.',
                    'errors' => $validator->errors()
                ], 422);
            }
            
            // Buscar ou criar anamnese
            $anamnese = Anamnese::firstOrCreate(
                [
                    'consulta_id' => $request->consulta_id,
                    'paciente_id' => $request->paciente_id
                ],
                []
            );
            
            // Atualizar com os dados do profissional
            $anamnese->update([
                'exame_fisico' => $request->exame_fisico,
                'hipotese_diagnostica' => $request->hipotese_diagnostica,
                'conduta_medica' => $request->conduta_medica,
                'pressao_arterial' => $request->pressao_arterial,
                'frequencia_cardiaca' => $request->frequencia_cardiaca,
                'temperatura' => $request->temperatura,
                'saturacao_oxigenio' => $request->saturacao_oxigenio,
                'observacoes_profissional' => $request->observacoes_profissional
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Anamnese do profissional salva com sucesso!',
                'anamnese' => $anamnese
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao salvar anamnese do profissional: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Tente novamente.'
            ], 500);
        }
    }



    /**
     * Gera resumo automaticamente com IA após salvar anamnese
     */
    private function gerarResumoAutomatico(Consulta $consulta, bool $isAtualizacao = false)
    {
        try {
            // Carregar dados necessários
            $consulta->load(['paciente.user', 'anamnese']);

            // Preparar dados do paciente
            $dadosPaciente = [
                'nome' => $consulta->paciente->user->name,
                'idade' => $consulta->paciente->user->birth_date 
                    ? $consulta->paciente->user->birth_date->diffInYears(now()) . ' anos'
                    : 'Não informada',
                'sexo' => $consulta->paciente->user->gender ?? 'Não informado',
                'telefone' => $consulta->paciente->user->phone,
                'cns' => $consulta->paciente->cns
            ];

            // Usar o serviço de IA
            $aiService = new \App\Services\AIService();
            
            if (!$aiService->isConfigured()) {
                Log::warning('Serviço de IA não configurado - resumo automático não gerado', [
                    'consulta_id' => $consulta->id,
                    'tipo' => $isAtualizacao ? 'atualização' : 'primeira_vez'
                ]);
                return;
            }

            $resultado = $aiService->gerarResumoConsulta($dadosPaciente, $consulta->anamnese);

            if ($resultado['success']) {
                // Salvar o resumo na consulta
                $consulta->update(['resumo_ia' => $resultado['resumo']]);

                $tipoOperacao = $isAtualizacao ? 'regenerado' : 'gerado';
                Log::info("Resumo automático {$tipoOperacao} e salvo", [
                    'consulta_id' => $consulta->id,
                    'paciente_id' => $consulta->paciente_id,
                    'tokens_utilizados' => $resultado['tokens_utilizados'],
                    'modelo' => $resultado['modelo'],
                    'tipo' => $isAtualizacao ? 'atualização' : 'primeira_vez'
                ]);
            } else {
                $tipoOperacao = $isAtualizacao ? 'regenerar' : 'gerar';
                Log::error("Erro ao {$tipoOperacao} resumo automático", [
                    'consulta_id' => $consulta->id,
                    'erro' => $resultado['error'],
                    'tipo' => $isAtualizacao ? 'atualização' : 'primeira_vez'
                ]);
            }
        } catch (\Exception $e) {
            $tipoOperacao = $isAtualizacao ? 'regenerar' : 'gerar';
            Log::error("Erro ao {$tipoOperacao} resumo automático: " . $e->getMessage(), [
                'consulta_id' => $consulta->id,
                'tipo' => $isAtualizacao ? 'atualização' : 'primeira_vez'
            ]);
        }
    }

    /**
     * Gera QR Code para captura de imagens via mobile
     */
    public function gerarQRCode(Consulta $consulta)
    {
        $user = Auth::user();
        
        // Verificar se o usuário tem permissão para acessar esta consulta
        // Pode ser o próprio paciente ou um profissional de saúde
        $hasPermission = false;
        
        if ($user->paciente && $user->paciente->id === $consulta->paciente_id) {
            // Usuário é o paciente da consulta
            $hasPermission = true;
            $paciente = $user->paciente;
        } elseif ($user->profissional) {
            // Usuário é um profissional de saúde - permitir acesso
            $hasPermission = true;
            $paciente = $consulta->paciente;
        }
        
        if (!$hasPermission || !$paciente) {
            abort(403, 'Acesso negado.');
        }
        
        // Gerar token único para esta sessão de upload
        $token = Str::random(32);
        
        // Armazenar informações da sessão no cache por 1 hora
        Cache::put("mobile_upload_session_{$token}", [
            'consulta_id' => $consulta->id,
            'paciente_id' => $paciente->id,
            'created_at' => now()
        ], 3600);
        
        // Gerar URL para a view mobile
        $mobileUrl = route('mobile.captura', ['token' => $token]);
        
        // Criar QR Code
        $qrCode = new QrCode($mobileUrl);
        
        $writer = new SvgWriter();
        $result = $writer->write($qrCode);
        
        // Retornar imagem do QR Code
        return response($result->getString())
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
    
    /**
     * View mobile para captura de imagens
     */
    public function mobileCaptura($token)
    {
        // Verificar se o token é válido
        $sessionData = Cache::get("mobile_upload_session_{$token}");
        
        if (!$sessionData) {
            abort(404, 'Sessão expirada ou inválida.');
        }
        
        return view('mobile.captura-imagem', compact('token', 'sessionData'));
    }
    
    /**
     * Upload de imagem via mobile
     */
    public function mobileUpload(Request $request, $token)
    {
        // Verificar se o token é válido
        $sessionData = Cache::get("mobile_upload_session_{$token}");
        
        if (!$sessionData) {
            return response()->json([
                'success' => false,
                'message' => 'Sessão expirada ou inválida.'
            ], 404);
        }
        
        // Validação
        $validator = Validator::make($request->all(), [
            'imagem' => 'required|file|image|mimes:jpeg,png,gif',
            'titulo' => 'required|string|max:255'
        ], [
            'imagem.required' => 'É obrigatório selecionar uma imagem.',
            'imagem.file' => 'O arquivo deve ser uma imagem válida.',
            'imagem.image' => 'O arquivo deve ser uma imagem.',
            'imagem.mimes' => 'A imagem deve ser do tipo: JPEG, PNG ou GIF.',
            'titulo.required' => 'O título é obrigatório.',
            'titulo.max' => 'O título não pode ter mais de 255 caracteres.'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação.',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $consulta = Consulta::findOrFail($sessionData['consulta_id']);
            $anamnese = $consulta->getOrCreateAnamnese();
            
            // Processar upload da imagem
            $imagem = $request->file('imagem');
            $titulo = $request->input('titulo');
            
            // Gerar nome único para o arquivo
            $nomeOriginal = $imagem->getClientOriginalName();
            $extensao = $imagem->getClientOriginalExtension();
            $nomeArquivo = time() . '_mobile_' . uniqid() . '.' . $extensao;
            
            // Salvar arquivo
            $caminhoArquivo = $imagem->storeAs(
                'anexos-anamnese/' . $consulta->id,
                $nomeArquivo,
                'public'
            );
            
            // Preparar dados do anexo
            $novoAnexo = [
                'titulo' => $titulo,
                'nome_original' => $nomeOriginal,
                'caminho' => $caminhoArquivo,
                'tamanho' => $imagem->getSize(),
                'tipo' => $imagem->getMimeType(),
                'data_upload' => now()->toDateTimeString(),
                'origem' => 'mobile'
            ];
            
            // Adicionar aos anexos existentes
            $anexosExistentes = $anamnese->anexos_imagens ?? [];
            $anexosExistentes[] = $novoAnexo;
            
            // Atualizar anamnese
            $anamnese->update(['anexos_imagens' => $anexosExistentes]);
            
            Log::info('Imagem enviada via mobile com sucesso', [
                'consulta_id' => $consulta->id,
                'arquivo' => $caminhoArquivo,
                'titulo' => $titulo
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Imagem enviada com sucesso!',
                'anexo' => $novoAnexo
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao fazer upload via mobile: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor.'
            ], 500);
        }
    }
    
    /**
     * Upload de imagem via AJAX (para atualização em tempo real)
     */
    public function uploadImagemAjax(Request $request)
    {
        $user = Auth::user();
        $paciente = $user->paciente;
        
        if (!$paciente) {
            return response()->json([
                'success' => false,
                'message' => 'Usuário não é um paciente.'
            ], 403);
        }
        
        // Validação
        $validator = Validator::make($request->all(), [
            'consulta_id' => 'required|exists:consultas,id',
            'imagem' => 'required|file|image|mimes:jpeg,png,gif|max:2048',
            'titulo' => 'required|string|max:255'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação.',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $consulta = Consulta::findOrFail($request->consulta_id);
            
            // Verificar permissões
            if ($consulta->paciente_id !== $paciente->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }
            
            $anamnese = $consulta->getOrCreateAnamnese();
            
            // Processar upload da imagem
            $imagem = $request->file('imagem');
            $titulo = $request->input('titulo');
            
            // Gerar nome único para o arquivo
            $nomeOriginal = $imagem->getClientOriginalName();
            $extensao = $imagem->getClientOriginalExtension();
            $nomeArquivo = time() . '_ajax_' . uniqid() . '.' . $extensao;
            
            // Salvar arquivo
            $caminhoArquivo = $imagem->storeAs(
                'anexos-anamnese/' . $consulta->id,
                $nomeArquivo,
                'public'
            );
            
            // Preparar dados do anexo
            $novoAnexo = [
                'titulo' => $titulo,
                'nome_original' => $nomeOriginal,
                'caminho' => $caminhoArquivo,
                'tamanho' => $imagem->getSize(),
                'tipo' => $imagem->getMimeType(),
                'data_upload' => now()->toDateTimeString(),
                'origem' => 'ajax'
            ];
            
            // Adicionar aos anexos existentes
            $anexosExistentes = $anamnese->anexos_imagens ?? [];
            $anexosExistentes[] = $novoAnexo;
            
            // Atualizar anamnese
            $anamnese->update(['anexos_imagens' => $anexosExistentes]);
            
            return response()->json([
                'success' => true,
                'message' => 'Imagem enviada com sucesso!',
                'anexo' => $novoAnexo,
                'url_imagem' => Storage::url($caminhoArquivo)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao fazer upload via AJAX: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor.'
            ], 500);
        }
    }

    /**
     * Verificar novas imagens adicionadas via mobile
     */
    public function verificarNovasImagens(Request $request, $consultaId)
    {
        try {
            $consulta = Consulta::findOrFail($consultaId);
            $anamnese = $consulta->anamnese;

            if (!$anamnese) {
                return response()->json(['success' => false, 'message' => 'Anamnese não encontrada'], 404);
            }

            $timestamp = $request->get('timestamp', 0);
            $timestampVerificacao = $timestamp / 1000; // Converter de milliseconds para seconds

            $anexos = $anamnese->anexos_imagens ?: [];
            $novasImagens = [];

            foreach ($anexos as $index => $anexo) {
                if (isset($anexo['data_upload'])) {
                    $dataUpload = strtotime($anexo['data_upload']);
                    if ($dataUpload > $timestampVerificacao) {
                        // Garantir que o anexo tenha todas as propriedades necessárias para o JavaScript
                        $anexoFormatado = $anexo;
                        
                        // Adicionar ID único se não existir
                        if (!isset($anexoFormatado['id'])) {
                            $anexoFormatado['id'] = $index;
                        }
                        
                        // Garantir que tenha a propriedade 'url' para o JavaScript
                        if (!isset($anexoFormatado['url']) && isset($anexo['caminho'])) {
                            $anexoFormatado['url'] = asset('storage/' . $anexo['caminho']);
                        }
                        
                        // Garantir que tenha 'nome' se não tiver
                        if (!isset($anexoFormatado['nome']) && isset($anexo['nome_original'])) {
                            $anexoFormatado['nome'] = $anexo['nome_original'];
                        }
                        
                        $novasImagens[] = $anexoFormatado;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'anexos' => $novasImagens,
                'novas_imagens' => $novasImagens, // Manter compatibilidade
                'total' => count($novasImagens)
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao verificar novas imagens: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erro interno do servidor'], 500);
        }
    }

    /**
     * Gera QR Code via AJAX para captura de imagens via mobile
     */
    public function gerarQRCodeAjax(Request $request)
    {
        try {
            $user = Auth::user();
            $consultaId = $request->input('consulta_id');
            
            if (!$consultaId) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID da consulta é obrigatório'
                ], 400);
            }
            
            // Buscar a consulta
            $consulta = Consulta::find($consultaId);
            
            if (!$consulta) {
                return response()->json([
                    'success' => false,
                    'message' => 'Consulta não encontrada'
                ], 404);
            }
            
            // Verificar se o usuário tem permissão para acessar esta consulta
            $hasPermission = false;
            
            if ($user->paciente && $user->paciente->id === $consulta->paciente_id) {
                // Usuário é o paciente da consulta
                $hasPermission = true;
                $paciente = $user->paciente;
            } elseif ($user->profissional) {
                // Usuário é um profissional de saúde - permitir acesso
                $hasPermission = true;
                $paciente = $consulta->paciente;
            }
            
            if (!$hasPermission || !$paciente) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }
            
            // Gerar token único para esta sessão de upload
            $token = Str::random(32);
            
            // Armazenar informações da sessão no cache por 1 hora
            Cache::put("mobile_upload_session_{$token}", [
                'consulta_id' => $consulta->id,
                'paciente_id' => $paciente->id,
                'created_at' => now()
            ], 3600);
            
            // Gerar URL para a view mobile
            $mobileUrl = route('mobile.captura', ['token' => $token]);
            
            // Criar QR Code
            $qrCode = new QrCode($mobileUrl);
            
            $writer = new SvgWriter();
            $result = $writer->write($qrCode);
            
            // Retornar dados em JSON
            return response()->json([
                'success' => true,
                'qr_code_svg' => $result->getString(),
                'mobile_url' => $mobileUrl,
                'token' => $token,
                'expires_at' => now()->addHour()->toISOString()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao gerar QR Code via AJAX: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }

}
