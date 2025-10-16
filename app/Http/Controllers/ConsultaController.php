<?php
namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Especialidade;
use App\Models\Profissional;
use App\Models\Agenda;
use App\Models\BloqueioAgenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ConsultaController extends Controller
{
    /**
     * Exibe o hist�rico de consultas do paciente
     */
    public function historico()
    {
        $paciente = Auth::user()->paciente;
        
        // Buscar especialidades para o filtro
        $especialidades = Especialidade::ativas()
            ->whereHas('profissionais')
            ->orderBy('nome')
            ->get();
        
        // Query base das consultas
        $query = Consulta::forPaciente($paciente->id)
            ->with(['Profissional.user', 'especialidade']);
            
        // Aplicar filtros se fornecidos
        if (request('status')) {
            $query->where('status', request('status'));
        }
        
        if (request('especialidade_id')) {
            $query->where('especialidade_id', request('especialidade_id'));
        }
        
        if (request('periodo')) {
            switch (request('periodo')) {
                case 'proximas':
                    $query->futuras();
                    break;
                case 'passadas':
                    $query->passadas();
                    break;
                case 'mes_atual':
                    $query->whereMonth('data_consulta', now()->month)
                          ->whereYear('data_consulta', now()->year);
                    break;
            }
        }
        
        $consultas = $query->ordenadaPorDataHorario()->paginate(10);
        
        // Estat�sticas r�pidas
        $estatisticas = [
            'total' => Consulta::forPaciente($paciente->id)->count(),
            'agendadas' => Consulta::forPaciente($paciente->id)->where('status', 'agendada')->count(),
            'concluidas' => Consulta::forPaciente($paciente->id)->where('status', 'concluida')->count(),
            'canceladas' => Consulta::forPaciente($paciente->id)->where('status', 'cancelada')->count(),
        ];
            
        return view('paciente.consultas.historico', compact('consultas', 'especialidades', 'estatisticas'));
    }

    /**
     * Interface unificada de agendamento
     */
    public function agendarUnificado()
    {
        $especialidades = Especialidade::ativas()
            ->whereHas('profissionais.agendas', function($query) {
                $query->where('ativo', true)
                      ->where(function($q) {
                          $q->whereNull('data_fim')
                            ->orWhere('data_fim', '>=', now());
                      });
            })
            ->withCount(['profissionais' => function($query) {
                $query->whereHas('agendas', function($q) {
                    $q->where('ativo', true)
                      ->where(function($subQ) {
                          $subQ->whereNull('data_fim')
                               ->orWhere('data_fim', '>=', now());
                      });
                });
            }])
            ->orderBy('nome')
            ->get();
            
        // Inicializar array de dias dispon�veis (ser� carregado via AJAX)
        $diasDisponiveis = [];
            
        return view('paciente.consultas.agendar', compact('especialidades', 'diasDisponiveis'));
    }



    /**
     * Finalizar agendamento
     */
    public function store(Request $request)
    {
        Log::info('=== IN�CIO DO M�TODO STORE ===');
        Log::info('Dados recebidos:', $request->all());
        
        $request->validate([
            'especialidade_id' => 'required|exists:especialidades,id',
            'profissional_id' => 'required|exists:profissionais,id',
            'data_consulta' => 'required|date|after_or_equal:today',
            'horario_inicio' => 'required|date_format:H:i',
            'horario_fim' => 'required|date_format:H:i',
            'observacoes_paciente' => 'nullable|string|max:1000',
            'tipo_consulta' => 'required|in:primeira_vez,retorno,urgencia,rotina'
        ]);
        
        Log::info('Valida��o passou com sucesso');
        
        $paciente = Auth::user()->paciente;
        Log::info('Paciente encontrado:', ['paciente_id' => $paciente->id]);
        
        // Verificar se n�o h� conflito de hor�rio
        Log::info('Verificando conflito de hor�rio...');
        if (Consulta::temConflitoHorario(
            $request->profissional_id,
            $request->data_consulta,
            $request->horario_inicio,
            $request->horario_fim
        )) {
            Log::warning('Conflito de hor�rio detectado');
            return back()->withErrors([
                'horario' => 'Este hor�rio n�o est� mais dispon�vel. Por favor, selecione outro hor�rio.'
            ])->withInput();
        }
        
        Log::info('Nenhum conflito de hor�rio detectado, prosseguindo...');
        
        try {
            DB::beginTransaction();
            Log::info('Transa��o iniciada');

            $consulta = Consulta::create([
                'paciente_id' => $paciente->id,
                'profissional_id' => $request->profissional_id,
                'especialidade_id' => $request->especialidade_id,
                'data_consulta' => $request->data_consulta,
                'horario_inicio' => $request->horario_inicio,
                'horario_fim' => $request->horario_fim,
                'status' => 'agendada',
                'observacoes_paciente' => $request->observacoes_paciente,
                'tipo_consulta' => $request->tipo_consulta,
                'confirmada_paciente' => true,
                'data_agendamento' => now()
            ]);
            
            Log::info('Consulta criada com sucesso:', ['consulta_id' => $consulta->id]);

            // Notificar o m�dico
            Log::info('Iniciando notifica��o do m�dico...');
            $medico = $consulta->profissional;
            Log::info('M�dico encontrado:', ['medico_id' => $medico ? $medico->id : null]);
            
            if ($medico && method_exists($medico, 'notify')) {
                try {
                    $medico->notify(new \App\Notifications\MedicoConsultaAgendadaNotification($consulta));
                    Log::info('Notifica��o do m�dico enviada com sucesso');
                } catch (\Exception $e) {
                    Log::error('Erro ao enviar notifica��o do m�dico:', ['erro' => $e->getMessage()]);
                }
            } else {
                Log::warning('M�dico n�o encontrado ou m�todo notify n�o existe');
            }

            // Criar notifica��o para o paciente
            Log::info('Criando notifica��o para o paciente...');
            try {
                \App\Http\Controllers\NotificacaoController::criarNotificacao(
                    $paciente->user_id,
                    'Consulta Agendada com Sucesso',
                    'Sua consulta foi agendada para ' . \Carbon\Carbon::parse($request->data_consulta)->format('d/m/Y') . 
                    ' �s ' . $request->horario_inicio . ' com ' . $medico->nome . 
                    ' (' . $consulta->especialidade->nome . ').',
                    'consulta_agendada',
                    route('paciente.consultas.historico')
                );
                Log::info('Notifica��o do paciente criada com sucesso');
            } catch (\Exception $e) {
                Log::error('Erro ao criar notifica��o do paciente:', ['erro' => $e->getMessage()]);
            }

            // Criar notifica��o para o profissional
        Log::info('Criando notifica��o para o profissional...');
            try {
                \App\Http\Controllers\NotificacaoController::criarNotificacao(
                    $medico->user_id,
                    'Nova Consulta Agendada',
                    'Uma nova consulta foi agendada por ' . $paciente->user->name . 
                    ' para ' . \Carbon\Carbon::parse($request->data_consulta)->format('d/m/Y') . 
                    ' �s ' . $request->horario_inicio . ' (' . $consulta->especialidade->nome . ').',
                    'consulta_agendada',
                    route('profissional.agenda')
                );
                Log::info('Notifica��o do profissional criada com sucesso');
            } catch (\Exception $e) {
                Log::error('Erro ao criar notifica��o do profissional:', ['erro' => $e->getMessage()]);
            }

            DB::commit();
            Log::info('Transa��o commitada com sucesso');

            return redirect()->route('paciente.consultas.sucesso', $consulta->id)
                           ->with('success', 'Consulta agendada com sucesso!');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao agendar consulta:', ['erro' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withErrors([
                'erro' => 'Erro ao agendar consulta. Tente novamente.'
            ])->withInput();
        }
    }

    /**
     * P�gina de sucesso do agendamento
     */
    public function sucesso($consultaId)
    {
        $consulta = Consulta::with(['Profissional.user', 'especialidade'])
                           ->where('paciente_id', Auth::user()->paciente->id)
                           ->findOrFail($consultaId);
                           
        return view('paciente.consultas.sucesso', compact('consulta'));
    }

    /**
     * M�todos auxiliares
     */
    
    private function getDiasDisponiveis($especialidadeId)
    {
        $diasDisponiveis = [];
        $hoje = Carbon::now();
        
    // Verificar pr�ximos 180 dias (6 meses)
    for ($i = 0; $i < 180; $i++) {
            $data = $hoje->copy()->addDays($i);
            $diaSemana = (string) $data->dayOfWeek; // 0=domingo, 1=segunda, etc.
            
            // Verificar se h� profissionais com agenda ativa neste dia
            $temProfissionaisDisponiveis = Profissional::where('especialidade_id', $especialidadeId)
                ->whereHas('agendas', function($query) use ($diaSemana, $data) {
                    $query->where('ativo', true)
                          ->whereJsonContains('dias_semana', $diaSemana)
                          ->where('data_inicio', '<=', $data)
                          ->where(function($q) use ($data) {
                              $q->whereNull('data_fim')
                                ->orWhere('data_fim', '>=', $data);
                          });
                })
                ->exists();
                
            if ($temProfissionaisDisponiveis) {
                // Contar profissionais dispon�veis neste dia (excluindo os com bloqueio aprovado)
                $profissionaisDisponiveis = Profissional::where('especialidade_id', $especialidadeId)
                    ->whereHas('agendas', function($query) use ($diaSemana, $data) {
                        $query->where('ativo', true)
                              ->whereJsonContains('dias_semana', $diaSemana)
                              ->where('data_inicio', '<=', $data)
                              ->where(function($q) use ($data) {
                                  $q->whereNull('data_fim')
                                    ->orWhere('data_fim', '>=', $data);
                              });
                    })
                    ->whereDoesntHave('bloqueiosAgenda', function($query) use ($data) {
                        $query->where('status', 'aprovado')
                              ->where(function($q) use ($data) {
                                  // Bloqueio de dia �nico
                                  $q->where('data_bloqueio', $data->format('Y-m-d'))
                                    // Ou bloqueio de faixa que inclui esta data
                                    ->orWhere(function($subQ) use ($data) {
                                        $subQ->whereNotNull('data_inicio')
                                             ->whereNotNull('data_fim')
                                             ->where('data_inicio', '<=', $data->format('Y-m-d'))
                                             ->where('data_fim', '>=', $data->format('Y-m-d'));
                                    });
                              });
                    })
                    ->count();
                
                // Contar hor�rios reais dispon�veis
                $horariosReais = $this->getHorariosDisponiveis($especialidadeId, $data->format('Y-m-d'));
                $horariosDisponiveis = $horariosReais->count();
                
                // S� adicionar o dia se houver pelo menos um hor�rio dispon�vel
                if ($horariosDisponiveis > 0) {
                    $diasDisponiveis[] = [
                        'data' => $data->format('Y-m-d'),
                        'data_formatada' => $data->format('d/m/Y'),
                        'dia_semana' => $this->getDiaSemanaPortugues($data->dayOfWeek),
                        'dia_semana_pt' => $this->getDiaSemanaPortugues($data->dayOfWeek),
                        'profissionais_disponiveis' => $profissionaisDisponiveis,
                        'horarios_disponiveis' => $horariosDisponiveis
                    ];
                }
            }
        }
        
        return collect($diasDisponiveis);
    }
    
    private function getHorariosDisponiveis($especialidadeId, $dataConsulta)
    {
        $data = Carbon::parse($dataConsulta);
        $diaSemana = (string) $data->dayOfWeek;
        $horariosDisponiveis = [];
        
        // Buscar profissionais com agenda ativa neste dia (excluindo os com bloqueio aprovado)
        $profissionais = Profissional::where('especialidade_id', $especialidadeId)
            ->whereHas('agendas', function($query) use ($diaSemana, $data) {
                $query->where('ativo', true)
                      ->whereJsonContains('dias_semana', $diaSemana)
                      ->where('data_inicio', '<=', $data)
                      ->where(function($q) use ($data) {
                          $q->whereNull('data_fim')
                            ->orWhere('data_fim', '>=', $data);
                      });
            })
            ->whereDoesntHave('bloqueiosAgenda', function($query) use ($dataConsulta) {
                $query->where('status', 'aprovado')
                      ->where(function($q) use ($dataConsulta) {
                          // Bloqueio de dia �nico
                          $q->where('data_bloqueio', $dataConsulta)
                            // Ou bloqueio de faixa que inclui esta data
                            ->orWhere(function($subQ) use ($dataConsulta) {
                                $subQ->whereNotNull('data_inicio')
                                     ->whereNotNull('data_fim')
                                     ->where('data_inicio', '<=', $dataConsulta)
                                     ->where('data_fim', '>=', $dataConsulta);
                            });
                      });
            })
            ->with('agendas')
            ->get();
            
        foreach ($profissionais as $profissional) {
            $agenda = $profissional->agendas->first();
            if (!$agenda) continue;
            
            $horarios = $this->gerarHorariosAgenda($agenda, $dataConsulta);
            
            foreach ($horarios as $horario) {
                $key = $horario['inicio'];
                if (!isset($horariosDisponiveis[$key])) {
                    $horariosDisponiveis[$key] = [
                        'horario_inicio' => $horario['inicio'],
                        'horario_fim' => $horario['fim'],
                        'duracao' => $agenda->duracao_consulta,
                        'profissionais' => [],
                        'profissionais_disponiveis' => 0
                    ];
                }
                $horariosDisponiveis[$key]['profissionais'][] = $profissional;
                $horariosDisponiveis[$key]['profissionais_disponiveis'] = count($horariosDisponiveis[$key]['profissionais']);
            }
        }
        
        // Filtrar apenas hor�rios que tenham pelo menos um profissional dispon�vel
        $horariosDisponiveis = array_filter($horariosDisponiveis, function($horario) {
            return $horario['profissionais_disponiveis'] > 0;
        });
        
        // Ordenar por hor�rio
        ksort($horariosDisponiveis);
        
        return collect($horariosDisponiveis);
    }
    
    private function getProfissionaisDisponiveis($especialidadeId, $dataConsulta, $horarioInicio)
    {
        $data = Carbon::parse($dataConsulta);
        $diaSemana = (string) $data->dayOfWeek;
        
        return Profissional::where('especialidade_id', $especialidadeId)
            ->whereHas('agendas', function($query) use ($diaSemana, $data, $horarioInicio) {
                $query->where('ativo', true)
                      ->whereJsonContains('dias_semana', $diaSemana)
                      ->where('data_inicio', '<=', $data)
                      ->where(function($q) use ($data) {
                          $q->whereNull('data_fim')
                            ->orWhere('data_fim', '>=', $data);
                      })
                      ->where('horario_inicio', '<=', $horarioInicio)
                      ->where('horario_fim', '>', $horarioInicio);
            })
            ->whereDoesntHave('consultas', function($query) use ($dataConsulta, $horarioInicio) {
                $query->where('data_consulta', $dataConsulta)
                      ->where('horario_inicio', $horarioInicio)
                      ->whereNotIn('status', ['cancelada']);
            })
            ->whereDoesntHave('bloqueiosAgenda', function($query) use ($dataConsulta) {
                $query->where('data_bloqueio', $dataConsulta)
                      ->where('status', 'aprovado');
            })
            ->with(['user', 'agendas'])
            ->get();
    }
    
    private function gerarHorariosAgenda($agenda, $dataConsulta)
    {
        $horarios = [];
        $inicio = Carbon::parse($agenda->horario_inicio);
        $fim = Carbon::parse($agenda->horario_fim);
        $duracaoConsulta = $agenda->duracao_consulta;
        $intervalo = $agenda->intervalo_entre_consultas;
        
        // Verificar se o profissional tem bloqueio aprovado para esta data
        $temBloqueio = BloqueioAgenda::where('profissional_id', $agenda->profissional_id)
            ->where('status', 'aprovado')
            ->where(function($q) use ($dataConsulta) {
                // Bloqueio de dia �nico
                $q->where('data_bloqueio', $dataConsulta)
                  // Ou bloqueio de faixa que inclui esta data
                  ->orWhere(function($subQ) use ($dataConsulta) {
                      $subQ->whereNotNull('data_inicio')
                           ->whereNotNull('data_fim')
                           ->where('data_inicio', '<=', $dataConsulta)
                           ->where('data_fim', '>=', $dataConsulta);
                  });
            })
            ->exists();
            
        // Se h� bloqueio aprovado, n�o gerar hor�rios
        if ($temBloqueio) {
            return $horarios;
        }
        
        $horarioAtual = $inicio->copy();
        
        while ($horarioAtual->copy()->addMinutes($duracaoConsulta)->lte($fim)) {
            // Verificar se n�o est� no hor�rio de pausa
            if ($agenda->inicio_pausa && $agenda->fim_pausa) {
                $inicioPausa = Carbon::parse($agenda->inicio_pausa);
                $fimPausa = Carbon::parse($agenda->fim_pausa);
                
                if ($horarioAtual->gte($inicioPausa) && $horarioAtual->lt($fimPausa)) {
                    $horarioAtual = $fimPausa->copy();
                    continue;
                }
            }
            
            // Verificar se n�o h� consulta j� agendada
            $horarioFimConsulta = $horarioAtual->copy()->addMinutes($duracaoConsulta);
            
            $temConflito = Consulta::where('profissional_id', $agenda->profissional_id)
                ->whereDate('data_consulta', $dataConsulta)
                ->whereTime('horario_inicio', $horarioAtual->format('H:i:s'))
                ->whereNotIn('status', ['cancelada'])
                ->exists();
                
            if (!$temConflito) {
                // Se � hoje, verificar se o hor�rio j� passou
                if ($dataConsulta === now()->toDateString()) {
                    if ($horarioAtual->format('H:i') <= now()->format('H:i')) {
                        $horarioAtual->addMinutes($duracaoConsulta + $intervalo);
                        continue;
                    }
                }
                
                $horarios[] = [
                    'inicio' => $horarioAtual->format('H:i'),
                    'fim' => $horarioFimConsulta->format('H:i')
                ];
            }
            
            $horarioAtual->addMinutes($duracaoConsulta + $intervalo);
        }
        
        return $horarios;
    }
    
    private function getAgendaProfissional($profissionalId, $dataConsulta)
    {
        $data = Carbon::parse($dataConsulta);
        $diaSemana = $data->dayOfWeek;
        
        return Agenda::where('profissional_id', $profissionalId)
            ->where('ativo', true)
            ->whereJsonContains('dias_semana', (string)$diaSemana)
            ->where('data_inicio', '<=', $data)
            ->where(function($q) use ($data) {
                $q->whereNull('data_fim')
                  ->orWhere('data_fim', '>=', $data);
            })
            ->first();
    }
    
    private function getDiaSemanaPortugues($dayOfWeek)
    {
        $dias = [
            0 => 'Domingo',
            1 => 'Segunda-feira',
            2 => 'Ter�a-feira',
            3 => 'Quarta-feira',
            4 => 'Quinta-feira',
            5 => 'Sexta-feira',
            6 => 'S�bado'
        ];
        
        return $dias[$dayOfWeek] ?? '';
    }

    /**
     * Iniciar videochamada para uma consulta
     */
    public function videochamada(Consulta $consulta)
    {
        // Carregar relacionamentos necess�rios
        $consulta->load([
            'paciente.user',
            'Profissional.user',
            'Profissional.especialidade',
            'especialidade',
            'anamnese'
        ]);
        
        $user = Auth::user();
        $isPaciente = $user->paciente !== null;
        $isProfissional = $user->profissional !== null;
        
        // Verificar se o usu�rio tem permiss�o para acessar esta consulta
        if ($isPaciente && $user->paciente->id !== $consulta->paciente_id) {
            abort(403, 'Acesso negado.');
        }
        
        if ($isProfissional && $user->profissional->id !== $consulta->profissional_id) {
            abort(403, 'Acesso negado.');
        }
        
        if (!$isPaciente && !$isProfissional) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se a consulta est� agendada ou confirmada
        if (!in_array($consulta->status, ['agendada', 'confirmada'])) {
            $redirectRoute = $isPaciente ? 'paciente.consultas.historico' : 'profissional.agenda';
            return redirect()->route($redirectRoute)
                ->with('error', 'Esta consulta n�o est� dispon�vel para videochamada.');
        }

        // Verificar se a anamnese foi preenchida (apenas para pacientes)
        if ($isPaciente && !$consulta->temAnamnesePreenchida()) {
            return redirect()->route('paciente.consultas.pre-consulta', $consulta)
                ->with('info', 'Por favor, preencha a anamnese antes de iniciar a videochamada.');
        }

        // Verificar se a consulta � para hoje ou no futuro pr�ximo (at� 30 minutos antes)
        // No modo debug, pula esta verifica��o
        if (!config('app.debug')) {
            $agora = now();
            $dataHoraConsulta = Carbon::parse($consulta->data_consulta . ' ' . $consulta->horario_inicio->format('H:i'));
            $inicioPermitido = $dataHoraConsulta->copy()->subMinutes(30);

            if ($agora->lt($inicioPermitido)) {
                $redirectRoute = $isPaciente ? 'paciente.consultas.historico' : 'profissional.agenda';
                return redirect()->route($redirectRoute)
                    ->with('error', 'A videochamada estar� dispon�vel 30 minutos antes do hor�rio agendado.');
            }
        }

        // Dados para a view
        $dadosVideochamada = [
            'agendamento_id' => $consulta->id,
            'paciente_nome' => $consulta->paciente->user->name,
            'medico_nome' => $consulta->profissional->user->name,
            'especialidade' => $consulta->especialidade->nome,
            'data_consulta' => $consulta->data_consulta,
            'horario_inicio' => $consulta->horario_inicio,
            'horario_fim' => $consulta->horario_fim,
            'sala_nome' => "SusAtende-CONSULTA-{$consulta->id}",
            'servidor_jitsi' => 'jitsi.riot.im',
            'user_type' => $isPaciente ? 'paciente' : 'profissional',
            'user_name' => $user->name,
            'consulta' => $consulta,
            'paciente' => $consulta->paciente
        ];
        
        // Adicionar dados da anamnese e prescri��es para profissionais
        if ($isProfissional) {
            if ($consulta->anamnese) {
                $dadosVideochamada['anamnese'] = $consulta->anamnese;
            }
            
            // Carregar prescri��es existentes do paciente
            $prescricoes = $consulta->paciente->prescricoes()
                ->with('Profissional.user')
                ->orderBy('data_prescricao', 'desc')
                ->get();
            $dadosVideochamada['prescricoes'] = $prescricoes;
            
            // Carregar exames existentes do paciente
            $exames = $consulta->paciente->exames()
                ->with('Profissional.user')
                ->orderBy('data_exame', 'desc')
                ->get();
            $dadosVideochamada['exames'] = $exames;
        }

        // Usar a view unificada de videochamada
        return view('shared.videochamada', $dadosVideochamada);
    }

    /**
     * API: Buscar dias dispon�veis para uma especialidade (vers�o normal)
     */
    public function apiDiasDisponiveis(Request $request)
    {
        $request->validate([
            'especialidade_id' => 'required|exists:especialidades,id'
        ]);

        $especialidadeId = $request->especialidade_id;
        $diasDisponiveis = $this->getDiasDisponiveis($especialidadeId);

        return response()->json([
            'success' => true,
            'dias' => $diasDisponiveis->map(function($dia) {
                return [
                    'data' => $dia['data'],
                    'data_formatada' => Carbon::parse($dia['data'])->format('d/m/Y'),
                    'dia_semana' => $this->getDiaSemanaPortugues(Carbon::parse($dia['data'])->dayOfWeek),
                    'horarios_count' => $dia['horarios_disponiveis']
                ];
            })
        ]);
    }

    /**
     * API: Buscar hor�rios dispon�veis para uma especialidade e data (vers�o normal)
     */
    public function apiHorariosDisponiveis(Request $request)
    {
        $request->validate([
            'especialidade_id' => 'required|exists:especialidades,id',
            'data_consulta' => 'required|date|after_or_equal:today'
        ]);

        $especialidadeId = $request->especialidade_id;
        $dataConsulta = $request->data_consulta;
        $horariosDisponiveis = $this->getHorariosDisponiveis($especialidadeId, $dataConsulta);

        return response()->json([
            'success' => true,
            'horarios' => collect($horariosDisponiveis)->map(function($horario) {
                return [
                    'inicio' => $horario['horario_inicio'],
                    'fim' => $horario['horario_fim'],
                    'profissionais_count' => $horario['profissionais_disponiveis']
                ];
            })->values()
        ]);
    }

    /**
     * API: Buscar hor�rios dispon�veis para uma especialidade e data (vers�o debug)
     */
    public function apiHorariosDisponiveisDebug(Request $request)
    {
        // Valida��o mais flex�vel para debug
        $especialidadeId = $request->get('especialidade_id', 1);
        $dataConsulta = $request->get('data_consulta', now()->addDays(7)->format('Y-m-d'));
        
        // Validar apenas se os par�metros foram fornecidos
        if ($request->has('especialidade_id')) {
            $request->validate([
                'especialidade_id' => 'exists:especialidades,id'
            ]);
        }
        
        if ($request->has('data_consulta')) {
            $request->validate([
                'data_consulta' => 'date'
            ]);
        }

        $horariosDisponiveis = $this->getHorariosDisponiveis($especialidadeId, $dataConsulta);

        return response()->json([
            'success' => true,
            'horarios' => collect($horariosDisponiveis)->map(function($horario) {
                return [
                    'inicio' => $horario['horario_inicio'],
                    'fim' => $horario['horario_fim'],
                    'profissionais_count' => $horario['profissionais_disponiveis']
                ];
            })->values()
        ]);
    }

    /**
     * API: Buscar profissionais dispon�veis para uma especialidade, data e hor�rio
     */
    public function apiProfissionaisDisponiveis(Request $request)
    {
        $request->validate([
            'especialidade_id' => 'required|exists:especialidades,id',
            'data_consulta' => 'required|date|after_or_equal:today',
            'horario_inicio' => 'required|date_format:H:i'
        ]);

        $especialidadeId = $request->especialidade_id;
        $dataConsulta = $request->data_consulta;
        $horarioInicio = $request->horario_inicio;
        $profissionaisDisponiveis = $this->getProfissionaisDisponiveis($especialidadeId, $dataConsulta, $horarioInicio);

        return response()->json([
            'success' => true,
            'profissionais' => $profissionaisDisponiveis->map(function($profissional) {
                $agenda = $profissional->agendas->first();
                return [
                    'id' => $profissional->id,
                    'nome' => $profissional->user->name,
                    'especialidade' => $profissional->especialidade->nome,
                    'registro' => $profissional->professional_registration,
                    'duracao_consulta' => $agenda ? $agenda->duracao_consulta : 30
                ];
            })
        ]);
    }

    /**
     * API: Buscar hor�rios dispon�veis para um profissional espec�fico
     */
    public function apiHorariosDisponiveisProfissional(Request $request)
    {
        try {
            $request->validate([
                'profissional_id' => 'required|exists:profissionais,id',
                'data_consulta' => 'required|date|after_or_equal:today'
            ]);

            $profissionalId = $request->profissional_id;
            $dataConsulta = $request->data_consulta;

            // Buscar agenda do profissional
            $agenda = \App\Models\Agenda::where('profissional_id', $profissionalId)
                ->where('ativo', true)
                ->where(function($query) {
                    $query->whereNull('data_fim')
                          ->orWhere('data_fim', '>=', now());
                })
                ->first();

            if (!$agenda) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profissional n�o possui agenda ativa'
                ]);
            }

            // Buscar hor�rios dispon�veis baseado na agenda do profissional
            $horariosDisponiveis = $this->getHorariosDisponiveisProfissional($profissionalId, $dataConsulta, $agenda);

            return response()->json([
                'success' => true,
                'horarios' => collect($horariosDisponiveis)->map(function($horario) {
                    return [
                        'inicio' => $horario['horario_inicio'],
                        'fim' => $horario['horario_fim']
                    ];
                })->values()
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar hor�rios dispon�veis: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Tente novamente.'
            ], 500);
        }
    }

    /**
     * Agendar consulta de retorno
     */
    public function agendarRetorno(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'especialidade_id' => 'required|exists:especialidades,id',
            'profissional_id' => 'required|exists:profissionais,id',
            'data_consulta' => 'required|date|after_or_equal:today',
            'horario_inicio' => 'required|date_format:H:i',
            'tipo_consulta' => 'required|string',
            'observacoes_paciente' => 'nullable|string|max:1000'
        ]);

        try {
            // Verificar se o profissional tem permiss�o para agendar para este paciente
            $user = Auth::user();
            $profissional = $user->profissional;
            
            if (!$profissional || $profissional->id != $request->profissional_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Voc� n�o tem permiss�o para agendar consultas para este profissional.'
                ], 403);
            }

            // Buscar agenda do profissional para obter dura��o da consulta
            $agenda = \App\Models\Agenda::where('profissional_id', $request->profissional_id)
                ->where('ativo', true)
                ->where(function($query) {
                    $query->whereNull('data_fim')
                          ->orWhere('data_fim', '>=', now());
                })
                ->first();

            if (!$agenda) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profissional n�o possui agenda ativa.'
                ], 400);
            }

            // Calcular hor�rio de fim baseado na dura��o da consulta
            $horarioInicio = \Carbon\Carbon::createFromFormat('H:i', $request->horario_inicio);
            $horarioFim = $horarioInicio->copy()->addMinutes($agenda->duracao_consulta);

            // Verificar se o hor�rio est� dispon�vel
            $conflito = Consulta::where('profissional_id', $request->profissional_id)
                ->where('data_consulta', $request->data_consulta)
                ->where('status', '!=', 'cancelada')
                ->where(function($query) use ($horarioInicio, $horarioFim) {
                    $query->whereBetween('horario_inicio', [$horarioInicio->format('H:i:s'), $horarioFim->format('H:i:s')])
                          ->orWhereBetween('horario_fim', [$horarioInicio->format('H:i:s'), $horarioFim->format('H:i:s')])
                          ->orWhere(function($q) use ($horarioInicio, $horarioFim) {
                              $q->where('horario_inicio', '<=', $horarioInicio->format('H:i:s'))
                                ->where('horario_fim', '>=', $horarioFim->format('H:i:s'));
                          });
                })
                ->exists();

            if ($conflito) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este hor�rio j� est� ocupado.'
                ], 400);
            }

            // Criar a consulta
            $consulta = Consulta::create([
                'paciente_id' => $request->paciente_id,
                'profissional_id' => $request->profissional_id,
                'especialidade_id' => $request->especialidade_id,
                'data_consulta' => $request->data_consulta,
                'horario_inicio' => $horarioInicio->format('H:i:s'),
                'horario_fim' => $horarioFim->format('H:i:s'),
                'status' => 'agendada',
                'observacoes_paciente' => $request->observacoes_paciente,
                'tipo_consulta' => $request->tipo_consulta,
                'confirmada_paciente' => true,
                'data_agendamento' => now()
            ]);

            // Buscar dados necess�rios para as notifica��es
            $paciente = \App\Models\Paciente::with('user')->find($request->paciente_id);
            $medico = \App\Models\Profissional::with('user')->find($request->profissional_id);
            $especialidade = \App\Models\Especialidade::find($request->especialidade_id);

            // Criar notifica��o para o paciente
            \App\Http\Controllers\NotificacaoController::criarNotificacao(
                $paciente->user_id,
                'Consulta de Retorno Agendada',
                'Sua consulta de retorno foi agendada para ' . \Carbon\Carbon::parse($request->data_consulta)->format('d/m/Y') . 
                ' �s ' . $request->horario_inicio . ' com ' . $medico->user->name . 
                ' (' . $especialidade->nome . ').',
                'consulta_agendada',
                route('paciente.consultas.historico')
            );

            // Criar notifica��o para o profissional
            \App\Http\Controllers\NotificacaoController::criarNotificacao(
                $medico->user_id,
                'Consulta de Retorno Agendada',
                'Uma consulta de retorno foi agendada por voc� para o paciente ' . $paciente->user->name . 
                ' em ' . \Carbon\Carbon::parse($request->data_consulta)->format('d/m/Y') . 
                ' �s ' . $request->horario_inicio . ' (' . $especialidade->nome . ').',
                'consulta_agendada',
                route('profissional.agenda')
            );

            return response()->json([
                'success' => true,
                'message' => 'Consulta de retorno agendada com sucesso!',
                'consulta' => [
                    'id' => $consulta->id,
                    'data_consulta' => $consulta->data_consulta->format('d/m/Y'),
                    'horario_inicio' => $consulta->horario_inicio->format('H:i'),
                    'horario_fim' => $consulta->horario_fim->format('H:i')
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao agendar consulta de retorno: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Tente novamente.'
            ], 500);
        }
    }

    /**
     * Obter hor�rios dispon�veis para um profissional espec�fico
     */
    private function getHorariosDisponiveisProfissional($profissionalId, $dataConsulta, $agenda)
    {
        $diaSemana = \Carbon\Carbon::parse($dataConsulta)->dayOfWeek;
        $horariosDisponiveis = [];

        // Verificar se o profissional trabalha neste dia
        $diasSemana = is_array($agenda->dias_semana) ? $agenda->dias_semana : json_decode($agenda->dias_semana, true);
        $trabalhaHoje = in_array($diaSemana, $diasSemana);

        if (!$trabalhaHoje) {
            return $horariosDisponiveis;
        }

        // Gerar hor�rios baseado na agenda
        $horarioInicio = $agenda->horario_inicio instanceof \Carbon\Carbon 
            ? $agenda->horario_inicio->copy() 
            : \Carbon\Carbon::createFromFormat('H:i:s', $agenda->horario_inicio);
        $horarioFim = $agenda->horario_fim instanceof \Carbon\Carbon 
            ? $agenda->horario_fim->copy() 
            : \Carbon\Carbon::createFromFormat('H:i:s', $agenda->horario_fim);
        $duracaoConsulta = $agenda->duracao_consulta;
        $intervaloConsultas = $agenda->intervalo_entre_consultas;

        // Buscar consultas j� agendadas para este dia
        $consultasAgendadas = Consulta::where('profissional_id', $profissionalId)
            ->where('data_consulta', $dataConsulta)
            ->where('status', '!=', 'cancelada')
            ->get();

        $horarioAtual = $horarioInicio->copy();
        
        while ($horarioAtual->copy()->addMinutes($duracaoConsulta)->lte($horarioFim)) {
            $horarioFimSlot = $horarioAtual->copy()->addMinutes($duracaoConsulta);
            
            // Verificar se este hor�rio est� livre
            $ocupado = $consultasAgendadas->contains(function($consulta) use ($horarioAtual, $horarioFimSlot) {
                $consultaInicio = \Carbon\Carbon::createFromFormat('H:i:s', $consulta->horario_inicio);
                $consultaFim = \Carbon\Carbon::createFromFormat('H:i:s', $consulta->horario_fim);
                
                return ($horarioAtual->lt($consultaFim) && $horarioFimSlot->gt($consultaInicio));
            });
            
            if (!$ocupado) {
                $horariosDisponiveis[] = [
                    'horario_inicio' => $horarioAtual->format('H:i'),
                    'horario_fim' => $horarioFimSlot->format('H:i')
                ];
            }
            
            $horarioAtual->addMinutes($duracaoConsulta + $intervaloConsultas);
        }

        return $horariosDisponiveis;
    }

    /**
     * Exibir p�gina de teste de dispositivos para pacientes
     */
    public function testeDispositivos(Consulta $consulta)
    {
        $user = Auth::user();
        
        // Verificar se o usu�rio � um paciente e tem permiss�o para acessar esta consulta
        if (!$user->paciente || $user->paciente->id !== $consulta->paciente_id) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se a consulta est� agendada ou confirmada
        if (!in_array($consulta->status, ['agendada', 'confirmada'])) {
            return redirect()->route('paciente.consultas.historico')
                ->with('error', 'Esta consulta n�o est� dispon�vel para teste de dispositivos.');
        }

        return view('shared.teste-dispositivos', compact('consulta'));
    }

    /**
     * Exibir p�gina de teste de dispositivos para profissionais
     */
    public function testeDispositivosProfissional(Consulta $consulta)
    {
        $user = Auth::user();
        
        // Verificar se o usu�rio � um profissional e tem permiss�o para acessar esta consulta
        if (!$user->profissional || $user->profissional->id !== $consulta->profissional_id) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se a consulta est� agendada ou confirmada
        if (!in_array($consulta->status, ['agendada', 'confirmada'])) {
            return redirect()->route('profissional.agenda')
                ->with('error', 'Esta consulta n�o est� dispon�vel para teste de dispositivos.');
        }

        return view('shared.teste-dispositivos', compact('consulta'));
    }

    /**
     * API para buscar retornos agendados
     */
    public function apiRetornosAgendados($pacienteId, $profissionalId)
    {
        try {
            $retornos = Consulta::where('paciente_id', $pacienteId)
                ->where('profissional_id', $profissionalId)
                ->where('tipo_consulta', 'retorno')
                ->where('data_consulta', '>=', now()->toDateString())
                ->where('status', '!=', 'cancelada')
                ->orderBy('data_consulta')
                ->orderBy('horario_inicio')
                ->get()
                ->map(function($retorno) {
                    return [
                        'id' => $retorno->id,
                        'data_consulta_formatada' => \Carbon\Carbon::parse($retorno->data_consulta)->format('d/m/Y'),
                        'horario_inicio_formatado' => $retorno->horario_inicio->format('H:i'),
                        'status' => $retorno->status,
                        'status_formatado' => ucfirst($retorno->status)
                    ];
                });

            return response()->json([
                'success' => true,
                'retornos' => $retornos
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao buscar retornos agendados: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar retornos agendados.'
            ], 500);
        }
    }

    /**
     * API para gerar resumo da consulta com IA
     */
    public function gerarResumoIA(Consulta $consulta)
    {
        try {
            // Verificar se o usu�rio tem permiss�o para acessar esta consulta
            $user = Auth::user();
            $isProfissional = $user->profissional !== null;
            
            if (!$isProfissional || $user->profissional->id !== $consulta->profissional_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }

            // Carregar dados necess�rios
            $consulta->load(['paciente.user', 'anamnese']);

            // Preparar dados do paciente
            $dadosPaciente = [
                'nome' => $consulta->paciente->user->name,
                'idade' => $consulta->paciente->user->birth_date 
                    ? $consulta->paciente->user->birth_date->diffInYears(now()) . ' anos'
                    : 'N�o informada',
                'sexo' => $consulta->paciente->user->gender ?? 'N�o informado',
                'telefone' => $consulta->paciente->user->phone,
                'cns' => $consulta->paciente->cns
            ];

            // Usar o servi�o de IA
            $aiService = new \App\Services\AIService();
            
            if (!$aiService->isConfigured()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Servi�o de IA n�o configurado.'
                ], 500);
            }

            $resultado = $aiService->gerarResumoConsulta($dadosPaciente, $consulta->anamnese);

            if ($resultado['success']) {
                // Salvar o resumo na consulta
                $consulta->update(['resumo_ia' => $resultado['resumo']]);

                // Log da gera��o de resumo
                Log::info('Resumo gerado por IA e salvo', [
                    'consulta_id' => $consulta->id,
                    'paciente_id' => $consulta->paciente_id,
                    'profissional_id' => $consulta->profissional_id,
                    'tokens_utilizados' => $resultado['tokens_utilizados'],
                    'modelo' => $resultado['modelo']
                ]);

                return response()->json([
                    'success' => true,
                    'resumo' => $resultado['resumo'],
                    'tokens_utilizados' => $resultado['tokens_utilizados'],
                    'modelo' => $resultado['modelo'],
                    'gerado_em' => now()->format('d/m/Y H:i:s')
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $resultado['error']
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Erro ao gerar resumo IA: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor.'
            ], 500);
        }
    }

    /**
     * Testar conectividade com a API de IA (método temporário para diagnóstico)
     */

}

