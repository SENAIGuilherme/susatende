@extends('layouts.app')

@section('title', 'Meus Bloqueios de Agenda')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('profissional.painel') }}">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Bloqueios de Agenda</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Meus Bloqueios de Agenda</h1>
            <p class="text-muted mb-0">Gerencie suas solicitações de bloqueio de agenda</p>
        </div>
        <a href="{{ route('profissional.bloqueios.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Nova Solicitação
        </a>
    </div>

    <!-- Estatísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">{{ $bloqueios->where('status', 'pendente')->count() }}</h5>
                            <p class="card-text mb-0">Pendentes</p>
                        </div>
                        <i class="fas fa-clock fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">{{ $bloqueios->where('status', 'aprovado')->count() }}</h5>
                            <p class="card-text mb-0">Aprovados</p>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">{{ $bloqueios->where('status', 'negado')->count() }}</h5>
                            <p class="card-text mb-0">Negados</p>
                        </div>
                        <i class="fas fa-times-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">{{ $bloqueios->count() }}</h5>
                            <p class="card-text mb-0">Total</p>
                        </div>
                        <i class="fas fa-calendar-alt fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Bloqueios -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Histórico de Solicitações</h5>
        </div>
        <div class="card-body">
            @if($bloqueios->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Data(s) do Bloqueio</th>
                                <th>Motivo</th>
                                <th>Status</th>
                                <th>Data da Solicitação</th>
                                <th>Tempo de Resposta</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bloqueios as $bloqueio)
                                <tr>
                                    <td>
                                        @if($bloqueio->isBloqueioFaixa())
                                            <strong>{{ $bloqueio->data_inicio->format('d/m/Y') }} a {{ $bloqueio->data_fim->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $bloqueio->getQuantidadeDias() }} {{ $bloqueio->getQuantidadeDias() == 1 ? 'dia' : 'dias' }}</small>
                                        @else
                                            <strong>{{ $bloqueio->data_bloqueio->format('d/m/Y') }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $bloqueio->data_bloqueio->format('l') }}</small>
                                        @endif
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
                                        {{ $bloqueio->data_solicitacao->format('d/m/Y H:i') }}
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $bloqueio->getTempoEspera() }}
                                        </small>
                                    </td>
                                    <td>
                                        <a href="{{ route('profissional.bloqueios.show', $bloqueio->id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Ver detalhes">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $bloqueios->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Nenhuma solicitação encontrada</h5>
                    <p class="text-muted mb-4">Você ainda não fez nenhuma solicitação de bloqueio de agenda.</p>
                    <a href="{{ route('profissional.bloqueios.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Fazer primeira solicitação
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>


@endsection
