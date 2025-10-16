@extends('layouts.app')

@section('title', 'Pesquisar Profissionais - Paciente')

@section('content')
<div class="painel-container fade-in">
    <div class="painel-header">
        <h1><i class="fas fa-search me-2"></i>Buscar Profissionais</h1>
        <p class="painel-subtitle">Encontre profissionais por nome ou especialidade</p>
    </div>

    <div class="search-container">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Filtros de Pesquisa</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('paciente.search-results') }}" class="search-form" id="searchForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="searchInput" class="form-label">Buscar por nome ou especialidade</label>
                            <input
                                type="text"
                                id="searchInput"
                                name="search"
                                class="form-input"
                                placeholder="Digite o nome do profissional ou especialidade..."
                                value="{{ $searchTerm ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="specialtySelect" class="form-label">Filtrar por especialidade</label>
                            <select id="specialtySelect" name="specialty" class="form-select">
                                <option value="">Todas as especialidades</option>
                                @foreach($especialidades as $especialidade)
                                <option value="{{ $especialidade->id }}"
                                    {{ (isset($especialidadeId) && $especialidadeId == $especialidade->id) ? 'selected' : '' }}>
                                    {{ $especialidade->nome }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Pesquisar</button>
                        <a href="{{ route('paciente.search-professionals') }}" class="btn btn-secondary">Limpar</a>
                    </div>
                </form>
            </div>
        </div>

        <div id="resultsContainer">
            @if(isset($profissionais))
            <div class="results-container">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            Resultados da Pesquisa
                            <span class="badge">{{ $profissionais->count() }} encontrado(s)</span>
                        </h3>
                    </div>
                    <div class="card-body">
                        @if($profissionais->count() > 0)
                        <div class="professionals-grid">
                            @foreach($profissionais as $profissional)
                            <div class="professional-card">
                                <div class="professional-info">
                                    <h4 class="professional-name">{{ $profissional->user->name }}</h4>
                                    <p class="professional-specialty">
                                        <strong>Especialidade:</strong>
                                        {{ $profissional->especialidade->nome ?? 'Não informada' }}
                                    </p>
                                    <div class="professional-details">
                                        <p><strong>E-mail:</strong> {{ $profissional->user->email }}</p>
                                        @if($profissional->user->phone)
                                        <p><strong>Telefone:</strong> {{ $profissional->user->phone }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="professional-actions">
                                    <button class="btn btn-primary btn-sm" disabled>
                                        Agendar Consulta
                                    </button>
                                    <button class="btn btn-secondary btn-sm" disabled>
                                        Enviar Mensagem
                                    </button>
                                    <small class="text-muted">Funcionalidades em desenvolvimento</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="no-results">
                            <p>Nenhum profissional encontrado com os critérios de pesquisa.</p>
                            <small class="text-muted">Tente ajustar os filtros ou usar termos diferentes.</small>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <div class="back-actions">
        <a href="{{ route('paciente.painel') }}" class="btn btn-outline-primary">
            ← Voltar
        </a>
    </div>
</div>


@endsection
