@extends('layouts.app')

@section('title', 'Detalhes da Agenda - Administrador')

@section('content')
<div class="detail-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Detalhes da Agenda</h2>
            <div class="header-actions">
                <a href="{{ route('admin.agenda.edit', $agenda) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Editar
                </a>
                <form action="{{ route('admin.agenda.toggle-status', $agenda) }}" method="POST" class="inline-form">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn {{ $agenda->ativo ? 'btn-secondary' : 'btn-success' }}">
                        <i class="fas {{ $agenda->ativo ? 'fa-pause' : 'fa-play' }}"></i> {{ $agenda->ativo ? 'Desativar' : 'Ativar' }}
                    </button>
                </form>
                <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar à Lista
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="detail-grid">
                <!-- Informações do Profissional -->
                <div class="detail-section">
                    <h4 class="section-title">👨‍⚕️ Profissional</h4>
                    <div class="info-card">
                        <div class="info-item">
                            <strong>Nome:</strong>
                            <span>{{ $agenda->profissional->user->name }}</span>
                        </div>
                        <div class="info-item">
                            <strong>E-mail:</strong>
                            <span>{{ $agenda->profissional->user->email }}</span>
                        </div>
                        @if($agenda->profissional->cpf)
                        <div class="info-item">
                            <strong>CPF:</strong>
                            <span>{{ $agenda->profissional->cpf }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Informações da Agenda -->
                <div class="detail-section">
                    <h4 class="section-title">📅 Configurações da Agenda</h4>
                    <div class="info-card">
                        <div class="info-item">
                            <strong>Status:</strong>
                            @if($agenda->ativo)
                            <span class="badge badge-success">✅ Ativa</span>
                            @else
                            <span class="badge badge-danger">❌ Inativa</span>
                            @endif
                        </div>
                        <div class="info-item">
                            <strong>Dias da Semana:</strong>
                            <span class="badge badge-info">{{ $agenda->getDiasSemanaLegivel() }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Horário de Funcionamento:</strong>
                            <span>{{ $agenda->horario_inicio->format('H:i') }} às {{ $agenda->horario_fim->format('H:i') }}</span>
                        </div>
                        @if($agenda->inicio_pausa && $agenda->fim_pausa)
                        <div class="info-item">
                            <strong>Horário de Pausa:</strong>
                            <span>{{ $agenda->inicio_pausa->format('H:i') }} às {{ $agenda->fim_pausa->format('H:i') }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Configurações de Consulta -->
                <div class="detail-section">
                    <h4 class="section-title">⏱️ Configurações de Consulta</h4>
                    <div class="info-card">
                        <div class="info-item">
                            <strong>Duração da Consulta:</strong>
                            <span class="badge badge-primary">{{ $agenda->duracao_consulta }} minutos</span>
                        </div>
                        <div class="info-item">
                            <strong>Intervalo Entre Consultas:</strong>
                            <span class="badge badge-secondary">{{ $agenda->intervalo_entre_consultas }} minutos</span>
                        </div>
                        <div class="info-item">
                            <strong>Consultas por Hora:</strong>
                            @php
                            $consultasPorHora = floor(60 / ($agenda->duracao_consulta + $agenda->intervalo_entre_consultas));
                            @endphp
                            <span class="badge badge-info">{{ $consultasPorHora }} consultas/hora</span>
                        </div>
                    </div>
                </div>

                <!-- Período de Validade -->
                <div class="detail-section">
                    <h4 class="section-title">📆 Período de Validade</h4>
                    <div class="info-card">
                        <div class="info-item">
                            <strong>Data de Início:</strong>
                            <span>{{ $agenda->data_inicio->format('d/m/Y') }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Data de Fim:</strong>
                            @if($agenda->data_fim)
                            <span>{{ $agenda->data_fim->format('d/m/Y') }}</span>
                            @else
                            <span class="text-muted">Indefinido</span>
                            @endif
                        </div>
                        <div class="info-item">
                            <strong>Status de Validade:</strong>
                            @if($agenda->isValidaEm(now()))
                            <span class="badge badge-success">✅ Válida</span>
                            @else
                            <span class="badge badge-warning">⚠️ Fora do período</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Informações Administrativas -->
                <div class="detail-section">
                    <h4 class="section-title">👤 Informações Administrativas</h4>
                    <div class="info-card">
                        <div class="info-item">
                            <strong>Criado por:</strong>
                            <span>{{ $agenda->administrador->user->name }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Data de Criação:</strong>
                            <span>{{ $agenda->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Última Atualização:</strong>
                            <span>{{ $agenda->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Resumo Semanal -->
                <div class="detail-section full-width">
                    <h4 class="section-title">📊 Resumo Semanal</h4>
                    <div class="info-card">
                        @php
                        $diasSemana = [
                        0 => 'Domingo',
                        1 => 'Segunda-feira',
                        2 => 'Terça-feira',
                        3 => 'Quarta-feira',
                        4 => 'Quinta-feira',
                        5 => 'Sexta-feira',
                        6 => 'Sábado'
                        ];

                        $horasTrabalhoPorDia = 0;
                        $horarioInicio = $agenda->horario_inicio;
                        $horarioFim = $agenda->horario_fim;

                        if ($agenda->inicio_pausa && $agenda->fim_pausa) {
                        $horasTrabalhoPorDia = ($horarioFim->diffInMinutes($horarioInicio) - $agenda->fim_pausa->diffInMinutes($agenda->inicio_pausa)) / 60;
                        } else {
                        $horasTrabalhoPorDia = $horarioFim->diffInMinutes($horarioInicio) / 60;
                        }

                        $horasSemanais = $horasTrabalhoPorDia * count($agenda->dias_semana);
                        $consultasPorDia = floor(($horasTrabalhoPorDia * 60) / ($agenda->duracao_consulta + $agenda->intervalo_entre_consultas));
                        $consultasSemanais = $consultasPorDia * count($agenda->dias_semana);
                        @endphp

                        <div class="summary-grid">
                            <div class="summary-item">
                                <div class="summary-number">{{ count($agenda->dias_semana) }}</div>
                                <div class="summary-label">Dias por Semana</div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-number">{{ number_format($horasSemanais, 1) }}h</div>
                                <div class="summary-label">Horas Semanais</div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-number">{{ $consultasPorDia }}</div>
                                <div class="summary-label">Consultas/Dia</div>
                            </div>
                            <div class="summary-item">
                                <div class="summary-number">{{ $consultasSemanais }}</div>
                                <div class="summary-label">Consultas/Semana</div>
                            </div>
                        </div>

                        <div class="weekly-schedule">
                            <h5>Cronograma Semanal:</h5>
                            <div class="schedule-days">
                                @foreach($diasSemana as $numero => $nome)
                                <div class="schedule-day {{ in_array($numero, $agenda->dias_semana) ? 'active' : 'inactive' }}">
                                    <div class="day-name">{{ substr($nome, 0, 3) }}</div>
                                    @if(in_array($numero, $agenda->dias_semana))
                                    <div class="day-hours">{{ $agenda->horario_inicio->format('H:i') }}-{{ $agenda->horario_fim->format('H:i') }}</div>
                                    @else
                                    <div class="day-hours">-</div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
