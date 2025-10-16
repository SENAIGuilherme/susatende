@extends('layouts.app')

@section('title', 'Notificações')

@section('content')
<div class="painel-container fade-in">
<div class="painel-header">
<h1 class="painel-welcome">Notificações</h1>
<p class="painel-subtitle">Gerencie suas notificações e mantenha-se atualizado</p>
    </div>

    <!-- Filtros e Ações -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex gap-3 flex-wrap">
                        <!-- Filtro por Status -->
                        <div class="filter-group">
                            <label class="filter-label">Status:</label>
                            <select class="form-control form-control-sm" id="statusFilter" onchange="filtrarNotificacoes()">
                                <option value="" {{ request('status') == '' ? 'selected' : '' }}>Todas</option>
                                <option value="nao_lidas" {{ request('status') == 'nao_lidas' ? 'selected' : '' }}>Não Lidas ({{ $naoLidas }})</option>
                                <option value="lidas" {{ request('status') == 'lidas' ? 'selected' : '' }}>Lidas</option>
                            </select>
                        </div>

                        <!-- Filtro por Tipo -->
                        <div class="filter-group">
                            <label class="filter-label">Tipo:</label>
                            <select class="form-control form-control-sm" id="tipoFilter" onchange="filtrarNotificacoes()">
                                <option value="todos" {{ request('tipo') == 'todos' ? 'selected' : '' }}>Todos</option>
                                <option value="info" {{ request('tipo') == 'info' ? 'selected' : '' }}>Informação</option>
                                <option value="success" {{ request('tipo') == 'success' ? 'selected' : '' }}>Sucesso</option>
                                <option value="warning" {{ request('tipo') == 'warning' ? 'selected' : '' }}>Aviso</option>
                                <option value="error" {{ request('tipo') == 'error' ? 'selected' : '' }}>Erro</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    @if($naoLidas > 0)
                    <button class="btn btn-primary btn-sm" onclick="marcarTodasComoLidas()">
                        <i class="fas fa-check-double"></i> Marcar Todas como Lidas
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Notificações -->
    @if($notificacoes->count() > 0)
        <div class="notifications-container">
            @foreach($notificacoes as $notificacao)
            <div class="notification-item {{ !$notificacao->lida ? 'notification-unread' : '' }}" data-id="{{ $notificacao->id }}">
                <div class="notification-content">
                    <div class="notification-header">
                        <div class="notification-type-icon @if($notificacao->tipo === 'consulta_agendada') success @elseif($notificacao->tipo === 'consulta_cancelada') danger @elseif($notificacao->tipo === 'lembrete_consulta') warning @endif">
                            @if($notificacao->tipo === 'consulta_agendada')
                                <i class="fas fa-calendar-plus"></i>
                            @elseif($notificacao->tipo === 'consulta_cancelada')
                                <i class="fas fa-calendar-times"></i>
                            @elseif($notificacao->tipo === 'lembrete_consulta')
                                <i class="fas fa-bell"></i>
                            @else
                                <i class="fas fa-info-circle"></i>
                            @endif
                        </div>
                        <div class="notification-meta">
                            <h5 class="notification-title">{{ $notificacao->titulo }}</h5>
                            <div class="notification-time">
                                <i class="fas fa-clock"></i>
                                {{ $notificacao->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <div class="notification-actions">
                            @if(!$notificacao->lida)
                                <button class="notification-action-btn btn-primary marcar-como-lida" data-id="{{ $notificacao->id }}" title="Marcar como lida">
                                    <i class="fas fa-eye"></i> Marcar lida
                                </button>
                            @else
                                <button class="notification-action-btn marcar-como-nao-lida" data-id="{{ $notificacao->id }}" title="Marcar como não lida">
                                    <i class="fas fa-eye-slash"></i> Não lida
                                </button>
                            @endif
                            <button class="notification-action-btn btn-danger excluir-notificacao" data-id="{{ $notificacao->id }}" title="Excluir">
                                <i class="fas fa-trash"></i> Excluir
                            </button>
                        </div>
                    </div>
                    <div class="notification-body">
                        <p class="notification-message">{{ $notificacao->mensagem }}</p>
                        @if($notificacao->url)
                            <a href="{{ $notificacao->url }}" class="btn btn-sm btn-primary notification-action-btn">
                                <i class="fas fa-external-link-alt"></i> Ver Detalhes
                            </a>
                        @endif
                    </div>
                </div>
                @if(!$notificacao->lida)
                    <div class="notification-indicator"></div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Paginação -->
        <div class="d-flex justify-content-center mt-4">
            {{ $notificacoes->appends(request()->query())->links() }}
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-bell-slash"></i>
            </div>
            <h3 class="empty-state-title">Nenhuma notificação encontrada</h3>
            <p class="empty-state-description">
                @if(request('status') || request('tipo'))
                    Não há notificações que correspondam aos filtros selecionados.
                @else
                    Você não possui notificações no momento.
                @endif
            </p>
            @if(request('status') || request('tipo'))
                <a href="{{ route('notificacoes.index') }}" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Limpar Filtros
                </a>
            @endif
        </div>
    @endif
</div>

<script>
function filtrarNotificacoes() {
    const status = document.getElementById('statusFilter').value;
    const tipo = document.getElementById('tipoFilter').value;
    
    const params = new URLSearchParams();
    if (status) params.append('status', status);
    if (tipo && tipo !== 'todos') params.append('tipo', tipo);
    
    const url = '{{ route("notificacoes.index") }}' + (params.toString() ? '?' + params.toString() : '');
    window.location.href = url;
}

function marcarTodasComoLidas() {
    if (confirm('Deseja marcar todas as notificações como lidas?')) {
        const formData = new FormData();
        formData.append('_method', 'PATCH');
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        fetch('{{ route("notificacoes.marcar-todas-como-lidas") }}', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao marcar notificações como lidas');
        });
    }
}

// Inicializar gerenciador de notificações quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    if (typeof NotificationManager !== 'undefined') {
        NotificationManager.initialize();
    }
});
</script>
@endsection
