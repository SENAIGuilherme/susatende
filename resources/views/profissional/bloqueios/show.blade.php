@extends('layouts.app')

@section('title', 'Detalhes da Solicitação')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('profissional.painel') }}">Painel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('profissional.bloqueios.index') }}">Bloqueios de Agenda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detalhes da Solicitação</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Detalhes da Solicitação</h1>
            <p class="text-muted mb-0">Solicitação #{{ $bloqueio->id }} - {{ $bloqueio->getDataFormatada() }}</p>
        </div>
        <div>
            <span class="badge bg-{{ $bloqueio->getStatusClass() }} fs-6 px-3 py-2">
                {{ $bloqueio->getStatusFormatado() }}
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informações da Solicitação -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-times me-2"></i>Informações da Solicitação
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Data(s) do Bloqueio</label>
                                <div class="fs-5">
                                    <i class="fas fa-calendar me-2 text-primary"></i>
                                    @if($bloqueio->isBloqueioFaixa())
                                        {{ $bloqueio->data_inicio->format('d/m/Y') }} a {{ $bloqueio->data_fim->format('d/m/Y') }}
                                        <small class="text-muted d-block">{{ $bloqueio->getQuantidadeDias() }} {{ $bloqueio->getQuantidadeDias() == 1 ? 'dia' : 'dias' }}</small>
                                    @else
                                        {{ $bloqueio->data_bloqueio->format('d/m/Y') }}
                                        <small class="text-muted d-block">{{ $bloqueio->data_bloqueio->format('l') }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Data da Solicitação</label>
                                <div class="fs-6">
                                    <i class="fas fa-clock me-2 text-info"></i>
                                    {{ $bloqueio->data_solicitacao->format('d/m/Y H:i') }}
                                    <small class="text-muted d-block">{{ $bloqueio->data_solicitacao->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted">Motivo do Bloqueio</label>
                        <div class="p-3 bg-light rounded">
                            <i class="fas fa-quote-left me-2 text-muted"></i>
                            {{ $bloqueio->motivo }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Status Atual</label>
                                <div>
                                    <span class="badge bg-{{ $bloqueio->getStatusClass() }} fs-6 px-3 py-2">
                                        <i class="fas fa-{{ $bloqueio->status === 'pendente' ? 'clock' : ($bloqueio->status === 'aprovado' ? 'check' : 'times') }} me-2"></i>
                                        {{ $bloqueio->getStatusFormatado() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Tempo de Resposta</label>
                                <div class="text-muted">
                                    <i class="fas fa-hourglass-half me-2"></i>
                                    {{ $bloqueio->getTempoEspera() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resposta do Administrador -->
            @if($bloqueio->status !== 'pendente')
                <div class="card">
                    <div class="card-header bg-{{ $bloqueio->status === 'aprovado' ? 'success' : 'danger' }} text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-{{ $bloqueio->status === 'aprovado' ? 'check-circle' : 'times-circle' }} me-2"></i>
                            Resposta do Administrador
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted">Administrador Responsável</label>
                                <div>
                                    <i class="fas fa-user-shield me-2 text-primary"></i>
                                    {{ $bloqueio->administrador->nome ?? 'Não informado' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted">Data da Resposta</label>
                                <div>
                                    <i class="fas fa-calendar-check me-2 text-info"></i>
                                    {{ $bloqueio->data_resposta->format('d/m/Y H:i') }}
                                    <small class="text-muted d-block">{{ $bloqueio->data_resposta->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>

                        @if($bloqueio->observacoes_admin)
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">
                                    {{ $bloqueio->status === 'aprovado' ? 'Observações' : 'Motivo da Negação' }}
                                </label>
                                <div class="p-3 bg-light rounded">
                                    <i class="fas fa-comment me-2 text-muted"></i>
                                    {{ $bloqueio->observacoes_admin }}
                                </div>
                            </div>
                        @endif

                        @if($bloqueio->status === 'aprovado')
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Bloqueio Ativo:</strong> 
                                @if($bloqueio->isBloqueioFaixa())
                                    O período de {{ $bloqueio->data_inicio->format('d/m/Y') }} a {{ $bloqueio->data_fim->format('d/m/Y') }} está bloqueado em sua agenda.
                                @else
                                    O dia {{ $bloqueio->data_bloqueio->format('d/m/Y') }} está bloqueado em sua agenda.
                                @endif 
                                Novos agendamentos não serão permitidos para esta data.
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Timeline -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>Histórico da Solicitação
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <!-- Solicitação Criada -->
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Solicitação Criada</h6>
                                <p class="timeline-text text-muted mb-1">
                                    Solicitação de bloqueio enviada para análise
                                </p>
                                <small class="text-muted">
                                    {{ $bloqueio->data_solicitacao->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>

                        @if($bloqueio->status !== 'pendente')
                            <!-- Resposta do Admin ou Cancelamento -->
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $bloqueio->status === 'aprovado' ? 'success' : ($bloqueio->status === 'cancelado' ? 'secondary' : 'danger') }}"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">
                                        @if($bloqueio->status === 'aprovado')
                                            Solicitação Aprovada
                                        @elseif($bloqueio->status === 'cancelado')
                                            Solicitação Cancelada
                                        @else
                                            Solicitação Negada
                                        @endif
                                    </h6>
                                    <p class="timeline-text text-muted mb-1">
                                        @if($bloqueio->status === 'aprovado')
                                            Bloqueio aprovado pelo administrador
                                        @elseif($bloqueio->status === 'cancelado')
                                            Solicitação cancelada pelo próprio profissional
                                        @else
                                            Solicitação negada pelo administrador
                                        @endif
                                    </p>
                                    <small class="text-muted">
                                        {{ $bloqueio->data_resposta->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        @else
                            <!-- Aguardando Resposta -->
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Aguardando Análise</h6>
                                    <p class="timeline-text text-muted mb-1">
                                        Solicitação em análise pelo administrador
                                    </p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>Em andamento
                                    </small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Ações -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-cogs me-2"></i>Ações
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('profissional.bloqueios.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>Ver Todas as Solicitações
                        </a>
                        
                        @if($bloqueio->status === 'pendente')
                            <form action="{{ route('profissional.bloqueios.cancelar', $bloqueio->id) }}" method="POST" 
                                  onsubmit="return confirm('Tem certeza que deseja cancelar esta solicitação?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-times me-2"></i>Cancelar Solicitação
                                </button>
                            </form>
                            <button class="btn btn-outline-warning" disabled>
                                <i class="fas fa-clock me-2"></i>Aguardando Resposta
                            </button>
                        @else
                            <a href="{{ route('profissional.bloqueios.create') }}" class="btn btn-outline-success">
                                <i class="fas fa-plus me-2"></i>Nova Solicitação
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informações Adicionais -->
            @if($bloqueio->status === 'aprovado')
                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-info-circle me-2"></i>Informações do Bloqueio
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="small mb-2">
                            <i class="fas fa-shield-alt me-2 text-success"></i>
                            <strong>Bloqueio Ativo:</strong> Novos agendamentos estão bloqueados para esta data.
                        </p>
                        <p class="small mb-2">
                            <i class="fas fa-calendar-check me-2 text-info"></i>
                            <strong>Consultas Existentes:</strong> Consultas já agendadas são mantidas.
                        </p>
                        <p class="small mb-0">
                            <i class="fas fa-clock me-2 text-warning"></i>
                            <strong>Duração:</strong> 
                            @if($bloqueio->isBloqueioFaixa())
                                O bloqueio é válido para todo o período selecionado ({{ $bloqueio->getQuantidadeDias() }} {{ $bloqueio->getQuantidadeDias() == 1 ? 'dia' : 'dias' }}).
                            @else
                                O bloqueio é válido apenas para o dia selecionado.
                            @endif
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>


@endsection
