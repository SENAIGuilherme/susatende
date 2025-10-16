@extends('layouts.app')

@section('title', 'Detalhes da Solicitação de Bloqueio')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.painel') }}">Painel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.bloqueios.index') }}">Bloqueios de Agenda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Solicitação #{{ $bloqueio->id }}</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Solicitação de Bloqueio #{{ $bloqueio->id }}</h1>
            <p class="text-muted mb-0">{{ $bloqueio->profissional->nome }} - {{ $bloqueio->data_bloqueio->format('d/m/Y') }}</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-{{ $bloqueio->getStatusClass() }} fs-6 px-3 py-2">
                {{ $bloqueio->getStatusFormatado() }}
            </span>
            @if($bloqueio->status === 'pendente')
                <button type="button" class="btn btn-success" onclick="aprovarBloqueio({{ $bloqueio->id }})">
                    <i class="fas fa-check me-2"></i>Aprovar
                </button>
                <button type="button" class="btn btn-danger" onclick="negarBloqueio({{ $bloqueio->id }})">
                    <i class="fas fa-times me-2"></i>Negar
                </button>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Informações do Profissional -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-md me-2"></i>Informações do Profissional
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                                    {{ substr($bloqueio->profissional->nome, 0, 2) }}
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $bloqueio->profissional->nome }}</h6>
                                    <p class="text-muted mb-0">{{ $bloqueio->profissional->especialidade->nome ?? 'Especialidade não informada' }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <strong class="text-muted">Email:</strong>
                                <span class="ms-2">{{ $bloqueio->profissional->email }}</span>
                            </div>
                            <div class="mb-2">
                                <strong class="text-muted">CRM:</strong>
                                <span class="ms-2">{{ $bloqueio->profissional->crm ?? 'Não informado' }}</span>
                            </div>
                            <div class="mb-2">
                                <strong class="text-muted">Telefone:</strong>
                                <span class="ms-2">{{ $bloqueio->profissional->telefone ?? 'Não informado' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalhes da Solicitação -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-times me-2"></i>Detalhes da Solicitação
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">Data do Bloqueio</label>
                                <div class="fs-4 text-primary">
                                    <i class="fas fa-calendar me-2"></i>
                                    {{ $bloqueio->data_bloqueio->format('d/m/Y') }}
                                    <small class="text-muted d-block fs-6">{{ $bloqueio->data_bloqueio->format('l') }}</small>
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
                        <div class="p-3 bg-light rounded border-start border-primary border-4">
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
                                <label class="form-label fw-bold text-muted">Tempo de Espera</label>
                                <div class="text-{{ $bloqueio->status === 'pendente' ? 'warning' : 'muted' }}">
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
                            Resposta Administrativa
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted">Administrador Responsável</label>
                                <div>
                                    <i class="fas fa-user-shield me-2 text-primary"></i>
                                    {{ $bloqueio->administrador->nome ?? 'Sistema' }}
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
                                    {{ $bloqueio->status === 'aprovado' ? 'Observações da Aprovação' : 'Motivo da Negação' }}
                                </label>
                                <div class="p-3 bg-light rounded border-start border-{{ $bloqueio->status === 'aprovado' ? 'success' : 'danger' }} border-4">
                                    <i class="fas fa-comment me-2 text-muted"></i>
                                    {{ $bloqueio->observacoes_admin }}
                                </div>
                            </div>
                        @endif

                        @if($bloqueio->status === 'aprovado')
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-shield-alt me-2"></i>
                                <strong>Bloqueio Ativo:</strong> O dia {{ $bloqueio->data_bloqueio->format('d/m/Y') }} está bloqueado na agenda do profissional. 
                                Novos agendamentos não serão permitidos para esta data.
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <!-- Ações Rápidas -->
            @if($bloqueio->status === 'pendente')
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>Ação Necessária
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">Esta solicitação está aguardando sua análise.</p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" onclick="aprovarBloqueio({{ $bloqueio->id }})">
                                <i class="fas fa-check me-2"></i>Aprovar Solicitação
                            </button>
                            <button type="button" class="btn btn-danger" onclick="negarBloqueio({{ $bloqueio->id }})">
                                <i class="fas fa-times me-2"></i>Negar Solicitação
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Timeline -->
            <div class="card mb-4">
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
                                    Profissional solicitou bloqueio da agenda
                                </p>
                                <small class="text-muted">
                                    {{ $bloqueio->data_solicitacao->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>

                        @if($bloqueio->status !== 'pendente')
                            <!-- Resposta do Admin -->
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $bloqueio->status === 'aprovado' ? 'success' : 'danger' }}"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">
                                        Solicitação {{ $bloqueio->status === 'aprovado' ? 'Aprovada' : 'Negada' }}
                                    </h6>
                                    <p class="timeline-text text-muted mb-1">
                                        {{ $bloqueio->status === 'aprovado' ? 'Bloqueio aprovado pelo administrador' : 'Solicitação negada pelo administrador' }}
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
                                        Solicitação em análise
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

            <!-- Informações Adicionais -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informações Importantes
                    </h6>
                </div>
                <div class="card-body">
                    @if($bloqueio->status === 'pendente')
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Tempo de Espera:</strong> {{ $bloqueio->getTempoEspera() }}
                        </div>
                    @endif

                    <div class="small mb-2">
                        <i class="fas fa-calendar me-2 text-primary"></i>
                        <strong>Data Solicitada:</strong> {{ $bloqueio->data_bloqueio->format('d/m/Y (l)') }}
                    </div>
                    
                    @if($bloqueio->status === 'aprovado')
                        <div class="small mb-2 text-success">
                            <i class="fas fa-shield-alt me-2"></i>
                            <strong>Bloqueio Ativo:</strong> Agenda bloqueada para novos agendamentos
                        </div>
                    @endif

                    <div class="small mb-2">
                        <i class="fas fa-user-clock me-2 text-info"></i>
                        <strong>Consultas Existentes:</strong> Mantidas normalmente
                    </div>

                    <div class="small">
                        <i class="fas fa-undo me-2 text-muted"></i>
                        <strong>Reversão:</strong> Pode ser alterada pelo administrador
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Modal de Aprovação -->
<div class="modal fade" id="modalAprovar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>Aprovar Solicitação
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAprovar" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="alert alert-success">
                        <i class="fas fa-info-circle me-2"></i>
                        Ao aprovar, o dia <strong>{{ $bloqueio->data_bloqueio->format('d/m/Y') }}</strong> será bloqueado na agenda do profissional.
                    </div>
                    <div class="mb-3">
                        <label for="observacoes_aprovacao" class="form-label">Observações (opcional)</label>
                        <textarea name="observacoes_admin" id="observacoes_aprovacao" class="form-control" 
                                  rows="3" placeholder="Adicione observações sobre a aprovação..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Confirmar Aprovação
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de Negação -->
<div class="modal fade" id="modalNegar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>Negar Solicitação
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formNegar" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Ao negar, a solicitação será rejeitada e o profissional será notificado.
                    </div>
                    <div class="mb-3">
                        <label for="motivo_negacao" class="form-label">Motivo da Negação <span class="text-danger">*</span></label>
                        <textarea name="observacoes_admin" id="motivo_negacao" class="form-control" 
                                  rows="3" placeholder="Explique o motivo da negação..." required></textarea>
                        <div class="form-text">Este motivo será enviado ao profissional via notificação.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-2"></i>Confirmar Negação
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>




@endsection
