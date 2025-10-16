@extends('layouts.app')

@section('title', 'Prescrições')

@section('content')
<div class="painel-container fade-in">
<div class="painel-header">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div class="d-flex align-items-center">
                <i class="fas fa-pills text-primary me-2"></i>
                <h4 class="mb-0">Prescrições e Medicamentos</h4>
            </div>
            <a href="{{ route('paciente.painel') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Voltar
            </a>
        </div>
        <p class="text-muted mb-0">Acompanhe suas prescrições médicas e medicamentos</p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('paciente.painel') }}">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Prescrições</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body">
            @if($prescricoes->count() > 0)
            <div class="row">
                @foreach($prescricoes as $prescricao)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 text-primary">
                                    <i class="fas fa-pills me-1"></i>
                                    {{ $prescricao->medicamento }}
                                </h6>
                                <span class="badge bg-primary">Prescrição</span>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $prescricao->data_prescricao->format('d/m/Y') }}
                            </small>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-user-md me-1"></i>
                                    Dr(a). {{ $prescricao->profissional->user->name }}
                                </small>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-info">Dosagem:</h6>
                                <p class="mb-2">{{ $prescricao->dosagem }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-info">Frequência:</h6>
                                <p class="mb-2">{{ $prescricao->frequencia }}</p>
                            </div>

                            <div class="mb-3">
                                <h6 class="text-info">Duração do Tratamento:</h6>
                                <p class="mb-2">{{ $prescricao->duracao_tratamento }}</p>
                            </div>

                            @if($prescricao->instrucoes_uso)
                            <div class="mb-3">
                                <h6 class="text-warning">Instruções de Uso:</h6>
                                <p class="mb-2 small">{{ $prescricao->instrucoes_uso }}</p>
                            </div>
                            @endif

                            @if($prescricao->observacoes)
                            <div class="mb-3">
                                <h6 class="text-warning">Observações:</h6>
                                <p class="mb-2 small">{{ $prescricao->observacoes }}</p>
                            </div>
                            @endif
                        </div>
                        <div class="card-footer text-muted">
                            <small>
                                <i class="fas fa-user-md"></i>
                                Prescrito por {{ $prescricao->profissional->user->name }}
                            </small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Paginação -->
            <div class="d-flex justify-content-center">
                {{ $prescricoes->links() }}
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">💊</div>
                <h3>Nenhuma prescrição encontrada</h3>
                <p>Você ainda não possui prescrições registradas.</p>
                <p class="text-muted">As prescrições aparecerão aqui após suas consultas médicas.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
