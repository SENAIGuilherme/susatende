@extends('layouts.app')

@section('title', 'Relatório de Bloqueios de Agenda')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.painel') }}">Painel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.bloqueios.index') }}">Bloqueios de Agenda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Relatório</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Relatório de Bloqueios de Agenda</h1>
            <p class="text-muted mb-0">Análise estatística das solicitações de bloqueio</p>
        </div>
        <div>
            <button class="btn btn-outline-primary" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Imprimir
            </button>
        </div>
    </div>

    <!-- Filtros de Período -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.bloqueios.relatorio') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="data_inicio" class="form-label">Data Início</label>
                    <input type="date" name="data_inicio" id="data_inicio" class="form-control" 
                           value="{{ request('data_inicio', now()->subMonth()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label for="data_fim" class="form-label">Data Fim</label>
                    <input type="date" name="data_fim" id="data_fim" class="form-control" 
                           value="{{ request('data_fim', now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label for="profissional" class="form-label">Profissional</label>
                    <select name="profissional" id="profissional" class="form-select">
                        <option value="">Todos os Profissionais</option>
                        @foreach($profissionais as $prof)
                            <option value="{{ $prof->id }}" {{ request('profissional') == $prof->id ? 'selected' : '' }}>
                                {{ $prof->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Filtrar
                        </button>
                        <a href="{{ route('admin.bloqueios.relatorio') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-refresh"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Estatísticas Gerais -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $estatisticas['total'] }}</h3>
                            <p class="mb-0">Total de Solicitações</p>
                        </div>
                        <div class="fs-1">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $estatisticas['pendentes'] }}</h3>
                            <p class="mb-0">Pendentes</p>
                            <small class="opacity-75">{{ $estatisticas['total'] > 0 ? round(($estatisticas['pendentes'] / $estatisticas['total']) * 100, 1) : 0 }}%</small>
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
                            <h3 class="mb-0">{{ $estatisticas['aprovados'] }}</h3>
                            <p class="mb-0">Aprovados</p>
                            <small class="opacity-75">{{ $estatisticas['total'] > 0 ? round(($estatisticas['aprovados'] / $estatisticas['total']) * 100, 1) : 0 }}%</small>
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
                            <h3 class="mb-0">{{ $estatisticas['negados'] }}</h3>
                            <p class="mb-0">Negados</p>
                            <small class="opacity-75">{{ $estatisticas['total'] > 0 ? round(($estatisticas['negados'] / $estatisticas['total']) * 100, 1) : 0 }}%</small>
                        </div>
                        <div class="fs-1">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Gráfico de Solicitações por Mês -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-line me-2"></i>Solicitações por Mês
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="chartSolicitacoesMes" height="100"></canvas>
                </div>
            </div>

            <!-- Top Profissionais -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-trophy me-2"></i>Profissionais com Mais Solicitações
                    </h5>
                </div>
                <div class="card-body">
                    @if($topProfissionais->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Posição</th>
                                        <th>Profissional</th>
                                        <th>Especialidade</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Aprovados</th>
                                        <th class="text-center">Negados</th>
                                        <th class="text-center">Taxa de Aprovação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topProfissionais as $index => $prof)
                                        <tr>
                                            <td>
                                                <span class="badge bg-{{ $index < 3 ? ['warning', 'secondary', 'dark'][$index] : 'light text-dark' }} fs-6">
                                                    {{ $index + 1 }}º
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        {{ substr($prof->nome, 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $prof->nome }}</div>
                                                        <small class="text-muted">{{ $prof->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $prof->especialidade->nome ?? 'N/A' }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-info">{{ $prof->total_bloqueios }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success">{{ $prof->bloqueios_aprovados }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-danger">{{ $prof->bloqueios_negados }}</span>
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $taxa = $prof->total_bloqueios > 0 ? round(($prof->bloqueios_aprovados / $prof->total_bloqueios) * 100, 1) : 0;
                                                @endphp
                                                <span class="badge bg-{{ $taxa >= 80 ? 'success' : ($taxa >= 60 ? 'warning' : 'danger') }}">
                                                    {{ $taxa }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">Nenhum dado encontrado</h6>
                            <p class="text-muted">Não há solicitações no período selecionado.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Gráfico de Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Distribuição por Status
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="chartStatus" height="200"></canvas>
                </div>
            </div>

            <!-- Métricas de Tempo -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-stopwatch me-2"></i>Métricas de Tempo
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Tempo Médio de Resposta</span>
                            <span class="fw-bold">{{ $metricas['tempo_medio_resposta'] ?? 'N/A' }}</span>
                        </div>
                        <div class="progress progress-height-6">
                            <div class="progress-bar bg-info progress-bar-width-75"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Resposta Mais Rápida</span>
                            <span class="fw-bold text-success">{{ $metricas['resposta_mais_rapida'] ?? 'N/A' }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Resposta Mais Lenta</span>
                            <span class="fw-bold text-warning">{{ $metricas['resposta_mais_lenta'] ?? 'N/A' }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-0">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted">Pendentes há mais tempo</span>
                            <span class="fw-bold text-danger">{{ $metricas['pendente_mais_antigo'] ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumo do Período -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-calendar me-2"></i>Resumo do Período
                    </h6>
                </div>
                <div class="card-body">
                    <div class="small mb-2">
                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                        <strong>Período:</strong> 
                        {{ request('data_inicio', now()->subMonth()->format('d/m/Y')) }} a 
                        {{ request('data_fim', now()->format('d/m/Y')) }}
                    </div>
                    
                    <div class="small mb-2">
                        <i class="fas fa-user-md me-2 text-success"></i>
                        <strong>Profissionais Ativos:</strong> {{ $estatisticas['profissionais_ativos'] ?? 0 }}
                    </div>
                    
                    <div class="small mb-2">
                        <i class="fas fa-calendar-times me-2 text-warning"></i>
                        <strong>Dias Bloqueados:</strong> {{ $estatisticas['dias_bloqueados'] ?? 0 }}
                    </div>
                    
                    <div class="small mb-2">
                        <i class="fas fa-chart-line me-2 text-info"></i>
                        <strong>Média Diária:</strong> {{ $estatisticas['media_diaria'] ?? '0' }} solicitações
                    </div>
                    
                    <div class="small">
                        <i class="fas fa-clock me-2 text-muted"></i>
                        <strong>Gerado em:</strong> {{ now()->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection
