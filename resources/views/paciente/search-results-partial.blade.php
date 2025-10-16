@if($profissionais->count() > 0)
<div class="results-container">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Resultados da Pesquisa
                <span class="badge">{{ $profissionais->count() }} encontrado(s)</span>
            </h3>
        </div>
        <div class="card-body">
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
        </div>
    </div>
</div>
@else
<div class="results-container">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Resultados da Pesquisa
                <span class="badge">0 encontrado(s)</span>
            </h3>
        </div>
        <div class="card-body">
            <div class="no-results">
                <p>Nenhum profissional encontrado com os critérios de pesquisa.</p>
                <small class="text-muted">Tente ajustar os filtros ou usar termos diferentes.</small>
            </div>
        </div>
    </div>
</div>
@endif
