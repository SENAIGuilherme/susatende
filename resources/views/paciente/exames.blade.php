@extends('layouts.app')

@section('title', 'Exames')

@section('content')
<div class="painel-container fade-in">
<div class="painel-header">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="d-flex align-items-center">
                <i class="fas fa-file-medical-alt me-2"></i>
                <h1 class="mb-0">Meus Exames</h1>
            </div>
            <a href="{{ route('paciente.painel') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left"></i>
                Voltar ao Painel
            </a>
        </div>
        <p class="painel-subtitle">Visualize todos os seus exames laboratoriais e de imagem</p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('paciente.painel') }}">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Exames</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body">
            @if($resultados->count() > 0)
            <div class="row">
                @foreach($resultados as $resultado)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-success">
                                    <i class="fas fa-vial me-1"></i>
                                    {{ $resultado->nome_exame }}
                                </h6>
                                <span class="badge bg-success">Exame</span>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $resultado->data_exame->format('d/m/Y') }}
                            </small>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-user-md me-1"></i>
                                    Dr(a). {{ $resultado->profissional->user->name }}
                                </small>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-info">Tipo de Exame:</h6>
                                <p class="mb-2">{{ $resultado->tipo_exame }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-info">Resultado:</h6>
                                <p class="mb-2">{{ $resultado->resultado }}</p>
                            </div>

                            @if($resultado->valores_referencia)
                            <div class="mb-3">
                                <h6 class="text-warning">Valores de Referência:</h6>
                                <p class="mb-2 small">{{ $resultado->valores_referencia }}</p>
                            </div>
                            @endif

                            @if($resultado->observacoes)
                            <div class="mb-3">
                                <h6 class="text-warning">Observações:</h6>
                                <p class="mb-2 small">{{ $resultado->observacoes }}</p>
                            </div>
                            @endif

                            @if($resultado->anexo)
                            <div class="mt-3">
                                <a href="{{ Storage::url($resultado->anexo) }}"
                                    class="btn btn-outline-success btn-sm"
                                    target="_blank">
                                    <i class="fas fa-download me-1"></i>
                                    Baixar Anexo
                                </a>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer bg-light">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Registrado em {{ $resultado->created_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Paginação -->
            <div class="d-flex justify-content-center mt-4">
                {{ $resultados->links() }}
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">🔬</div>
                <h3>Nenhum exame encontrado</h3>
                <p>Seus exames aparecerão aqui quando estiverem disponíveis.</p>
                <p class="text-muted">Os resultados são disponibilizados após a realização dos exames solicitados.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
