@extends('layouts.app')

@section('title', 'Consulta Agendada com Sucesso')

@section('content')
<div class="painel-container fade-in">
    <div class="success-container">
        <div class="success-animation">
            <div class="checkmark-circle">
                <div class="checkmark"></div>
            </div>
        </div>

        <div class="success-content">
            <h1 class="success-title">Consulta Agendada com Sucesso!</h1>
            <p class="success-subtitle">Sua consulta foi confirmada e você receberá um e-mail de confirmação em breve.</p>
        </div>

        <div class="appointment-details-card">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-calendar-check me-2"></i>
                        Detalhes da Consulta
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-hashtag"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">Número da Consulta</span>
                                    <span class="detail-value">#{{ str_pad($consulta->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-stethoscope"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">Especialidade</span>
                                    <span class="detail-value">{{ $consulta->especialidade->nome }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">Profissional</span>
                                    <span class="detail-value">{{ $consulta->profissional->user->name }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">Data</span>
                                    <span class="detail-value">{{ $consulta->data_consulta->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">Horário</span>
                                    <span class="detail-value">{{ $consulta->horario_inicio->format('H:i') }} às {{ $consulta->horario_fim->format('H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="detail-item">
                                <div class="detail-icon">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div class="detail-content">
                                    <span class="detail-label">Status</span>
                                    <span class="detail-value">
                                        <span class="badge bg-warning">{{ $consulta->getStatusFormatado() }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($consulta->observacoes_paciente)
                    <div class="mt-4">
                        <h6 class="mb-2">
                            <i class="fas fa-comment-medical me-2"></i>
                            Suas Observações
                        </h6>
                        <div class="alert alert-light">
                            <p class="mb-0">{{ $consulta->observacoes_paciente }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="next-steps-card mt-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list-check me-2"></i>
                        Próximos Passos
                    </h5>
                </div>
                <div class="card-body">
                    <div class="steps-list">
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h6>Confirmação por E-mail</h6>
                                <p>Você receberá um e-mail de confirmação com todos os detalhes da consulta.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h6>Preparação</h6>
                                <p>Prepare os documentos necessários e chegue com 15 minutos de antecedência.</p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h6>Acompanhamento</h6>
                                <p>Você pode acompanhar o status da consulta no seu histórico.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="action-buttons mt-4">
            <a href="{{ route('paciente.consultas.historico') }}" class="btn btn-primary btn-lg me-3">
                <i class="fas fa-history me-2"></i>
                Ver Histórico de Consultas
            </a>
            <a href="{{ route('paciente.painel') }}" class="btn btn-outline-secondary btn-lg">
                <i class="fas fa-home me-2"></i>
                Voltar
            </a>
        </div>
    </div>
</div>


@endsection
