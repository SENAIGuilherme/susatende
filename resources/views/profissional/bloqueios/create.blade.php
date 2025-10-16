@extends('layouts.app')

@section('title', 'Nova Solicitação de Bloqueio')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('profissional.painel') }}">Painel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('profissional.bloqueios.index') }}">Bloqueios de Agenda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nova Solicitação</li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="mb-4">
        <h1 class="h3 mb-0">Nova Solicitação de Bloqueio</h1>
        <p class="text-muted mb-0">Solicite o bloqueio de um dia específico ou uma faixa de dias em sua agenda</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Formulário -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-times me-2"></i>Dados da Solicitação
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profissional.bloqueios.store') }}" method="POST" id="bloqueioForm">
                        @csrf
                        
                        <!-- Tipo de Bloqueio -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i>Tipo de Bloqueio *
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_bloqueio" id="dia_unico" value="dia_unico" checked>
                                        <label class="form-check-label" for="dia_unico">
                                            <i class="fas fa-calendar-day me-1"></i>Dia Único
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_bloqueio" id="faixa_datas" value="faixa_datas">
                                        <label class="form-check-label" for="faixa_datas">
                                            <i class="fas fa-calendar-week me-1"></i>Faixa de Datas
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Única -->
                        <div class="mb-3" id="campo_data_unica">
                            <label for="data_bloqueio" class="form-label">
                                <i class="fas fa-calendar me-1"></i>Data do Bloqueio *
                            </label>
                            <input type="date" 
                                   class="form-control @error('data_bloqueio') is-invalid @enderror" 
                                   id="data_bloqueio" 
                                   name="data_bloqueio" 
                                   value="{{ old('data_bloqueio') }}"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('data_bloqueio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Selecione a data que deseja bloquear. Deve ser uma data futura.
                            </div>
                        </div>

                        <!-- Faixa de Datas -->
                        <div id="campo_faixa_datas" style="display: none;">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="data_inicio" class="form-label">
                                        <i class="fas fa-calendar-plus me-1"></i>Data de Início *
                                    </label>
                                    <input type="date" 
                                           class="form-control @error('data_inicio') is-invalid @enderror" 
                                           id="data_inicio" 
                                           name="data_inicio" 
                                           value="{{ old('data_inicio') }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                    @error('data_inicio')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="data_fim" class="form-label">
                                        <i class="fas fa-calendar-minus me-1"></i>Data de Fim *
                                    </label>
                                    <input type="date" 
                                           class="form-control @error('data_fim') is-invalid @enderror" 
                                           id="data_fim" 
                                           name="data_fim" 
                                           value="{{ old('data_fim') }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                    @error('data_fim')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-text mb-3">
                                <i class="fas fa-info-circle me-1"></i>
                                Selecione o período que deseja bloquear. A data de fim deve ser posterior à data de início.
                            </div>
                        </div>

                        <!-- Motivo -->
                        <div class="mb-4">
                            <label for="motivo" class="form-label">
                                <i class="fas fa-comment me-1"></i>Motivo do Bloqueio *
                            </label>
                            <textarea class="form-control @error('motivo') is-invalid @enderror" 
                                      id="motivo" 
                                      name="motivo" 
                                      rows="4" 
                                      placeholder="Descreva o motivo para o bloqueio da agenda (mínimo 10 caracteres)"
                                      required>{{ old('motivo') }}</textarea>
                            @error('motivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <span id="charCount">0</span>/500 caracteres
                                <span class="text-muted ms-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Seja específico sobre o motivo. Isso ajudará na análise da solicitação.
                                </span>
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Enviar Solicitação
                            </button>
                            <a href="{{ route('profissional.bloqueios.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Voltar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Informações Importantes -->
            <div class="card">
                <div class="card-header bg-info text-black">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informações Importantes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">
                            <i class="fas fa-clock me-1"></i>Processo de Aprovação
                        </h6>
                        <p class="small text-muted mb-0">
                            Sua solicitação será enviada para análise do administrador. 
                            Você receberá uma notificação com a decisão.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-warning">
                            <i class="fas fa-exclamation-triangle me-1"></i>Prazo de Solicitação
                        </h6>
                        <p class="small text-muted mb-0">
                            Faça a solicitação com antecedência. Bloqueios de última hora 
                            podem não ser aprovados.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-success">
                            <i class="fas fa-shield-alt me-1"></i>Consultas Existentes
                        </h6>
                        <p class="small text-muted mb-0">
                            Se já houver consultas agendadas para o dia, elas serão 
                            mantidas mesmo com o bloqueio aprovado.
                        </p>
                    </div>

                    <div>
                        <h6 class="text-danger">
                            <i class="fas fa-ban me-1"></i>Cancelamento
                        </h6>
                        <p class="small text-muted mb-0">
                            Solicitações pendentes não podem ser canceladas. 
                            Entre em contato com o administrador se necessário.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Dicas -->
            <div class="card mt-3">
                <div class="card-header bg-success text-white">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Dicas para Aprovação
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Seja claro e específico no motivo</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Solicite com antecedência adequada</small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Evite solicitações frequentes</small>
                        </li>
                        <li>
                            <i class="fas fa-check text-success me-2"></i>
                            <small>Justifique a necessidade do bloqueio</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script inline carregado');
    
    const form = document.querySelector('#bloqueioForm');
    if (!form) {
        console.log('Formulário não encontrado');
        return;
    }
    
    console.log('Formulário encontrado');
    
    const radioButtons = form.querySelectorAll('input[name="tipo_bloqueio"]');
    const campoDataUnica = document.getElementById('campo_data_unica');
    const campoFaixaDatas = document.getElementById('campo_faixa_datas');
    
    console.log('Elementos:', {
        radioButtons: radioButtons.length,
        campoDataUnica: !!campoDataUnica,
        campoFaixaDatas: !!campoFaixaDatas
    });
    
    function toggleFields() {
        const selectedValue = Array.from(radioButtons).find(radio => radio.checked)?.value;
        console.log('Valor selecionado:', selectedValue);
        
        if (selectedValue === 'dia_unico') {
            console.log('Mostrando data única');
            if (campoDataUnica) campoDataUnica.style.display = 'block';
            if (campoFaixaDatas) campoFaixaDatas.style.display = 'none';
        } else if (selectedValue === 'faixa_datas') {
            console.log('Mostrando faixa de datas');
            if (campoDataUnica) campoDataUnica.style.display = 'none';
            if (campoFaixaDatas) campoFaixaDatas.style.display = 'block';
        }
    }
    
    // Configurar estado inicial
    toggleFields();
    
    // Event listeners
    radioButtons.forEach(radio => {
        radio.addEventListener('change', toggleFields);
    });
});
</script>
@endpush

{{-- Script functionality moved to BlockingFormValidator class in app.js --}}
