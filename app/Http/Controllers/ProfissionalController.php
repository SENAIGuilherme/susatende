<?php
namespace App\Http\Controllers;

use App\Models\Profissional;
use App\Models\Especialidade;
use App\Models\Consulta;
use App\Models\SoapRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class ProfissionalController extends Controller
{


    /**
     * Exibe o painel unificado do profissional
     */
    public function painel()
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        $consultasHoje = [];
        if ($profissional) {
            // Buscar consultas do dia atual
            $consultasHoje = Consulta::forProfissional($profissional->id)
                ->whereDate('data_consulta', today())
                ->with(['paciente.user', 'especialidade'])
                ->ordenadaPorDataHorario()
                ->get();
        }
        
        return view('shared.painel', compact('consultasHoje'))->with('userType', 'profissional');
    }

    /**
     * Exibe o formulário de edição de perfil
     */
    public function editProfile()
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        $especialidades = Especialidade::where('ativo', true)->orderBy('nome')->get();
        
        return view('shared.edit-profissional', [
            'user' => $user,
            'profissional' => $profissional,
            'especialidades' => $especialidades,
            'isAdmin' => false,
            'formAction' => route('profissional.profile.update'),
            'cancelUrl' => route('profissional.painel')
        ]);
    }

    /**
     * Atualiza o perfil do profissional
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        if (!$profissional) {
            return redirect()->route('profissional.painel')->with('error', 'Perfil de profissional não encontrado!');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'cpf' => ['required', 'string', function ($attribute, $value, $fail) {
                $cpf = preg_replace('/[^0-9]/', '', $value);
                if (strlen($cpf) !== 11) {
                    $fail('O CPF deve ter exatamente 11 dígitos.');
                }
            }, 'unique:users,cpf,' . $user->id],
            'phone' => 'required|string|max:15',
            'birth_date' => 'required|date|before:today',

            'especialidade_id' => 'nullable|exists:especialidades,id',
        ]);
        
        DB::transaction(function () use ($user, $profissional, $request) {
            // Atualizar dados básicos do usuário
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'cpf' => $request->cpf,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
            ]);
            
            // Atualizar dados específicos do profissional
            $profissional->update([
                'especialidade_id' => $request->especialidade_id,
            ]);
        });
        
        return redirect()->route('profissional.painel')->with('success', 'Perfil atualizado com sucesso!');
    }

    /**
     * Exibe a agenda do profissional
     */
    public function agenda()
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        if (!$profissional) {
            return redirect()->route('profissional.painel')->with('error', 'Perfil de profissional não encontrado!');
        }

        // Buscar todas as consultas do profissional, ordenadas por data e horário
        $consultas = Consulta::forProfissional($profissional->id)
            ->with(['paciente.user', 'especialidade'])
            ->ordenadaPorDataHorario()
            ->paginate(15);

        // Buscar configurações da agenda do profissional
        $configuracoesAgenda = \App\Models\Agenda::where('profissional_id', $profissional->id)
            ->ativas()
            ->with(['profissional.user', 'administrador.user'])
            ->get();

        return view('profissional.agenda', compact('consultas', 'configuracoesAgenda'));
    }

    /**
     * Exibe os detalhes completos de uma consulta
     */
    public function detalhesConsulta(Consulta $consulta)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        // Verificar se o profissional tem acesso a esta consulta
        if (!$profissional || $consulta->profissional_id !== $profissional->id) {
            abort(403, 'Acesso negado a esta consulta.');
        }
        
        // Carregar todos os relacionamentos necessários
        $consulta->load([
            'paciente.user',
            'especialidade',
            'profissional.user',
            'anamnese'
        ]);
        
        // Carregar dados SOAP se existirem
        $soapRecord = SoapRecord::where('consulta_id', $consulta->id)->first();
        
        return view('profissional.consulta-detalhes', compact('consulta', 'soapRecord'));
    }

    /**
     * Conclui uma consulta e marca como finalizada
     */
    public function concluirConsulta(Request $request, Consulta $consulta)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        // Verificar se o profissional tem acesso a esta consulta
        if (!$profissional || $consulta->profissional_id !== $profissional->id) {
            return response()->json(['error' => 'Acesso negado a esta consulta.'], 403);
        }
        
        // Verificar se a consulta já não foi concluída
        if ($consulta->status === 'concluida') {
            return response()->json(['error' => 'Esta consulta já foi concluída.'], 400);
        }
        
        try {
            DB::transaction(function () use ($consulta, $request, $profissional) {
                // Atualizar o status da consulta para concluída
                $consulta->update([
                    'status' => 'concluida',
                    'observacoes_finais' => $request->input('observacoes_finais'),
                    'data_conclusao' => now(),
                ]);
                
                // Buscar dados da anamnese
                $anamnese = \App\Models\Anamnese::where('consulta_id', $consulta->id)->first();
                
                // Buscar prescrições do paciente criadas recentemente (últimos 7 dias)
                $prescricoes = \App\Models\Prescricao::where('paciente_id', $consulta->paciente_id)
                    ->where('profissional_id', $consulta->profissional_id)
                    ->where('created_at', '>=', now()->subDays(7))
                    ->get();
                
                // Buscar exames do paciente criados recentemente (últimos 7 dias)
                $exames = \App\Models\Exame::where('paciente_id', $consulta->paciente_id)
                    ->where('profissional_id', $consulta->profissional_id)
                    ->where('created_at', '>=', now()->subDays(7))
                    ->get();
                
                // Preparar dados para o histórico clínico
                $medicamentos = '';
                if ($prescricoes->count() > 0) {
                    $medicamentos = $prescricoes->map(function($prescricao) {
                        return $prescricao->medicamento . ' - ' . $prescricao->dosagem . ' - ' . $prescricao->frequencia . ' por ' . $prescricao->duracao_tratamento;
                    })->implode('; ');
                }
                
                $exames_solicitados = '';
                if ($exames->count() > 0) {
                    $exames_solicitados = $exames->map(function($exame) {
                        return $exame->nome_exame . ' (' . $exame->tipo_exame . ')';
                    })->implode('; ');
                }
                
                // Preparar dados da anamnese completos
                $dados_anamnese = '';
                if ($anamnese) {
                    $dados_anamnese = json_encode([
                        'idade' => $anamnese->idade,
                        'sexo' => $anamnese->sexo,
                        'medicamentos_uso' => $anamnese->medicamentos_uso,
                        'alergias' => $anamnese->alergias,
                        'cirurgias_anteriores' => $anamnese->cirurgias_anteriores,
                        'fumante' => $anamnese->fumante,
                        'alcool' => $anamnese->alcool,
                        'atividade_fisica' => $anamnese->atividade_fisica,
                        'doencas_cronicas' => $anamnese->doencas_cronicas,
                        'sintomas_principais' => $anamnese->sintomas_principais,
                        'inicio_sintomas' => $anamnese->inicio_sintomas,
                        'intensidade_dor' => $anamnese->intensidade_dor,
                        'observacoes' => $anamnese->observacoes,
                        'exame_fisico' => $anamnese->exame_fisico,
                        'preenchida_em' => $anamnese->preenchida_em,
                    ], JSON_UNESCAPED_UNICODE);
                }
                
                // Preparar anexos_imagens como string JSON se existir
                $anexos_imagens_json = null;
                if ($anamnese && $anamnese->anexos_imagens) {
                    $anexos_imagens_json = is_array($anamnese->anexos_imagens) 
                        ? json_encode($anamnese->anexos_imagens, JSON_UNESCAPED_UNICODE) 
                        : $anamnese->anexos_imagens;
                }

                // Criar registro no histórico clínico
                \App\Models\HistoricoClinico::create([
                    'paciente_id' => $consulta->paciente_id,
                    'profissional_id' => $consulta->profissional_id,
                    'data_consulta' => $consulta->data_consulta,
                    'tipo_consulta' => $consulta->tipo_consulta,
                    'diagnostico' => $anamnese ? $anamnese->hipotese_diagnostica : null,
                    'observacoes' => $consulta->observacoes_finais ?: ($anamnese ? $anamnese->observacoes_profissional : null),
                    'medicamentos' => $medicamentos,
                    'exames_solicitados' => $exames_solicitados,
                    'procedimentos' => $anamnese ? $anamnese->conduta_medica : null,
                    'peso' => $anamnese ? $anamnese->peso : null,
                    'altura' => $anamnese ? $anamnese->altura : null,
                    'pressao_arterial' => $anamnese ? $anamnese->pressao_arterial : null,
                    'temperatura' => $anamnese ? $anamnese->temperatura : null,
                    'frequencia_cardiaca' => $anamnese ? $anamnese->frequencia_cardiaca : null,
                    'saturacao_oxigenio' => $anamnese ? $anamnese->saturacao_oxigenio : null,
                    'anexos_imagens' => $anexos_imagens_json,
                    'resumo_ia' => $consulta->resumo_ia,
                    'transcricoes' => null, // Campo para futuras implementações
                    'dados_anamnese' => $dados_anamnese,
                    'retornos_agendados' => null, // Campo para futuras implementações
                ]);
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Consulta concluída com sucesso! Dados salvos no histórico clínico.',
                'redirect' => route('profissional.agenda')
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao concluir a consulta: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibe o histórico de consultas do profissional
     */
    public function consultas()
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        if (!$profissional) {
            return redirect()->route('profissional.painel')->with('error', 'Perfil de profissional não encontrado!');
        }

        // Buscar histórico clínico das consultas realizadas pelo profissional
        $historico = \App\Models\HistoricoClinico::where('profissional_id', $profissional->id)
            ->with([
                'paciente.user',
                'profissional.user',
                'profissional.especialidade'
            ])
            ->orderBy('data_consulta', 'desc')
            ->paginate(10);

        return view('profissional.consultas', compact('historico'));
    }

    /**
     * Salva os dados SOAP da consulta
     */
    public function salvarSOAP(Request $request, Consulta $consulta)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        // Verificar se o profissional tem acesso a esta consulta
        if (!$profissional || $consulta->profissional_id !== $profissional->id) {
            return response()->json(['error' => 'Acesso negado a esta consulta.'], 403);
        }
        
        $request->validate([
            'subjetivo' => 'required|string|max:2000',
            'objetivo' => 'required|string|max:2000',
            'avaliacao' => 'required|string|max:2000',
            'plano' => 'required|string|max:2000',
            'observacoes' => 'nullable|string|max:1000',
        ]);
        
        try {
            // Buscar ou criar registro SOAP para esta consulta
            $soapRecord = SoapRecord::updateOrCreate(
                ['consulta_id' => $consulta->id],
                [
                    'paciente_id' => $consulta->paciente_id,
                    'profissional_id' => $profissional->id,
                    'subjetivo' => $request->subjetivo,
                    'objetivo' => $request->objetivo,
                    'avaliacao' => $request->avaliacao,
                    'plano' => $request->plano,
                    'observacoes' => $request->observacoes,
                    'registrado_em' => now()
                ]
            );
            
            return response()->json([
                'success' => true,
                'message' => 'Dados SOAP salvos com sucesso!',
                'soap' => [
                    'subjetivo' => $soapRecord->subjetivo,
                    'objetivo' => $soapRecord->objetivo,
                    'avaliacao' => $soapRecord->avaliacao,
                    'plano' => $soapRecord->plano,
                    'observacoes' => $soapRecord->observacoes,
                    'data_registro' => $soapRecord->registrado_em->format('d/m/Y H:i')
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao salvar dados SOAP: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Carrega os dados SOAP da consulta
     */
    public function carregarSOAP(Consulta $consulta)
    {
        $user = Auth::user();
        $profissional = $user->profissional;
        
        // Verificar se o profissional tem acesso a esta consulta
        if (!$profissional || $consulta->profissional_id !== $profissional->id) {
            return response()->json(['error' => 'Acesso negado a esta consulta.'], 403);
        }
        
        try {
            $soapRecord = SoapRecord::where('consulta_id', $consulta->id)->first();
            
            if ($soapRecord) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'subjetivo' => $soapRecord->subjetivo,
                        'objetivo' => $soapRecord->objetivo,
                        'avaliacao' => $soapRecord->avaliacao,
                        'plano' => $soapRecord->plano,
                        'observacoes' => $soapRecord->observacoes,
                        'data_registro' => $soapRecord->registrado_em->format('d/m/Y H:i')
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => true,
                    'data' => null
                ]);
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erro ao carregar dados SOAP: ' . $e->getMessage()
            ], 500);
        }
    }
}
