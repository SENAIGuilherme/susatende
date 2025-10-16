@extends('layouts.app')

@section('title', 'Gerenciar Bloqueios de Agenda')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.painel') }}">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Bloqueios de Agenda</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Gerenciar Bloqueios de Agenda</h1>
            <p class="text-muted mb-0">Analise e responda às solicitações de bloqueio dos profissionais</p>
        </div>
        <div>
            <a href="{{ route('admin.bloqueios.relatorio') }}" class="btn btn-outline-info">
                <i class="fas fa-chart-bar me-2"></i>Relatório
            </a>
        </div>
    </div>

    <!-- Estatísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $estatisticas['pendentes'] }}</h4>
                            <p class="mb-0">Pendentes</p>
                        </div>
                        <div class="fs-1">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $estatisticas['aprovados'] }}</h4>
                            <p class="mb-0">Aprovados</p>
                        </div>
                        <div class="fs-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $estatisticas['negados'] }}</h4>
                            <p class="mb-0">Negados</p>
                        </div>
                        <div class="fs-1">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $estatisticas['total'] }}</h4>
                            <p class="mb-0">Total</p>
                        </div>
                        <div class="fs-1">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.bloqueios.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Todos os Status</option>
                        <option value="pendente" {{ request('status') === 'pendente' ? 'selected' : '' }}>Pendente</option>
                        <option value="aprovado" {{ request('status') === 'aprovado' ? 'selected' : '' }}>Aprovado</option>
                        <option value="negado" {{ request('status') === 'negado' ? 'selected' : '' }}>Negado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="profissional" class="form-label">Profissional</label>
                    <input type="text" name="profissional" id="profissional" class="form-control" 
                           placeholder="Nome do profissional" value="{{ request('profissional') }}">
                </div>
                <div class="col-md-2">
                    <label for="data_inicio" class="form-label">Data Início</label>
                    <input type="date" name="data_inicio" id="data_inicio" class="form-control" 
                           value="{{ request('data_inicio') }}">
                </div>
                <div class="col-md-2">
                    <label for="data_fim" class="form-label">Data Fim</label>
                    <input type="date" name="data_fim" id="data_fim" class="form-control" 
                           value="{{ request('data_fim') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="{{ route('admin.bloqueios.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de Solicitações -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Solicitações de Bloqueio
                @if($bloqueios->total() > 0)
                    <span class="badge bg-secondary ms-2">{{ $bloqueios->total() }}</span>
                @endif
            </h5>
        </div>
        <div class="card-body p-0">
            @if($bloqueios->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Profissional</th>
                                <th>Data do Bloqueio</th>
                                <th>Motivo</th>
                                <th>Status</th>
                                <th>Solicitado em</th>
                                <th>Tempo de Espera</th>
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bloqueios as $bloqueio)
                                <tr class="{{ $bloqueio->status === 'pendente' ? 'table-warning' : '' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                {{ substr($bloqueio->profissional->nome, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $bloqueio->profissional->nome }}</div>
                                                <small class="text-muted">{{ $bloqueio->profissional->especialidade->nome ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $bloqueio->data_bloqueio->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ $bloqueio->data_bloqueio->format('l') }}</small>
                                    </td>
                                    <td>
                                        <div class="text-truncate text-truncate-200" title="{{ $bloqueio->motivo }}">
                                            {{ $bloqueio->motivo }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $bloqueio->getStatusClass() }}">
                                            {{ $bloqueio->getStatusFormatado() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>{{ $bloqueio->data_solicitacao->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ $bloqueio->data_solicitacao->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="text-{{ $bloqueio->status === 'pendente' ? 'warning' : 'muted' }}">
                                            {{ $bloqueio->getTempoEspera() }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.bloqueios.show', $bloqueio) }}" 
                                               class="btn btn-sm btn-outline-info" title="Ver Detalhes">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($bloqueio->status === 'pendente')
                                                <button type="button" class="btn btn-sm btn-outline-success" 
                                                        onclick="aprovarBloqueio({{ $bloqueio->id }})" title="Aprovar">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        onclick="negarBloqueio({{ $bloqueio->id }})" title="Negar">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                @if($bloqueios->hasPages())
                    <div class="card-footer">
                        {{ $bloqueios->appends(request()->query())->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Nenhuma solicitação encontrada</h5>
                    <p class="text-muted">Não há solicitações de bloqueio com os filtros aplicados.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
