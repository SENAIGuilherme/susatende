@extends('layouts.app')

@section('title', 'Histórico Clínico - Paciente')

@section('content')
<div class="painel-container fade-in">
<div class="painel-header">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <h1><i class="fas fa-history me-2"></i>Meu Histórico Clínico</h1>
            <a href="{{ route('paciente.painel') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Voltar
            </a>
        </div>
        <p class="painel-subtitle">Visualize seu histórico médico completo, incluindo consultas, diagnósticos e tratamentos</p>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('paciente.painel') }}">Painel</a></li>
            <li class="breadcrumb-item active" aria-current="page">Histórico Clínico</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body">
            @if($historico->count() > 0)
            <div class="historico-list">
                @foreach($historico as $registro)
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-light" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#collapse{{ $registro->id }}" aria-expanded="false" aria-controls="collapse{{ $registro->id }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0 text-info">
                                    <i class="fas fa-stethoscope me-1"></i>
                                    Consulta - {{ $registro->tipo_consulta }}
                                </h6>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $registro->data_consulta->format('d/m/Y H:i') }}
                                </small>
                                @if($registro->profissional && $registro->profissional->user)
                                <div class="mt-1">
                                    <small class="text-muted">
                                        <i class="fas fa-user-md me-1"></i>
                                        Dr(a). {{ $registro->profissional->user->name }}
                                        @if($registro->profissional->especialidade)
                                        - {{ $registro->profissional->especialidade->nome }}
                                        @endif
                                    </small>
                                </div>
                                @endif
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-info me-2">Histórico</span>
                                <i class="fas fa-chevron-down collapse-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="collapse" id="collapse{{ $registro->id }}">
                        <div class="card-body">
                        @if($registro->diagnostico)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-diagnoses me-1"></i>Diagnóstico:</h6>
                            <p class="mb-0">{{ $registro->diagnostico }}</p>
                        </div>
                        @endif

                        @if($registro->observacoes)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-notes-medical me-1"></i>Observações:</h6>
                            <p class="mb-0">{{ $registro->observacoes }}</p>
                        </div>
                        @endif

                        @if($registro->medicamentos)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-pills me-1"></i>Medicamentos Prescritos:</h6>
                            <p class="mb-0">{{ $registro->medicamentos }}</p>
                        </div>
                        @endif

                        @if($registro->exames_solicitados)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-vial me-1"></i>Exames Solicitados:</h6>
                            <p class="mb-0">{{ $registro->exames_solicitados }}</p>
                        </div>
                        @endif

                        @if($registro->procedimentos)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-procedures me-1"></i>Procedimentos Realizados:</h6>
                            <p class="mb-0">{{ $registro->procedimentos }}</p>
                        </div>
                        @endif

                        @if($registro->resumo_ia)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-robot me-1"></i>Resumo Gerado pela IA:</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-0">{{ $registro->resumo_ia }}</p>
                            </div>
                        </div>
                        @endif

                        @if($registro->anexos_imagens)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-images me-1"></i>Imagens Anexadas:</h6>
                            <div class="row">
                                @php
                                    $imagens = json_decode($registro->anexos_imagens, true);
                                @endphp
                                @if($imagens && is_array($imagens))
                                    @foreach($imagens as $imagem)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                                <h6 class="card-title">{{ $imagem['titulo'] ?? 'Imagem' }}</h6>
                                                <p class="card-text small text-muted">
                                                    {{ $imagem['nome_original'] ?? 'Arquivo' }}<br>
                                                    <small>{{ isset($imagem['tamanho']) ? number_format($imagem['tamanho']/1024, 1) . ' KB' : '' }}</small>
                                                </p>
                                                @if(isset($imagem['caminho']) && file_exists(storage_path('app/public/' . $imagem['caminho'])))
                                                <a href="{{ asset('storage/' . $imagem['caminho']) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>Visualizar
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        @endif

                        @if($registro->dados_anamnese)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-clipboard-list me-1"></i>Dados da Pré-Consulta:</h6>
                            <div class="accordion" id="accordion{{ $registro->id }}">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $registro->id }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $registro->id }}" aria-expanded="false" aria-controls="collapse{{ $registro->id }}">
                                            <i class="fas fa-info-circle me-2"></i>Ver Detalhes da Anamnese
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $registro->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $registro->id }}" data-bs-parent="#accordion{{ $registro->id }}">
                                        <div class="accordion-body">
                                            @php
                                                $anamnese = json_decode($registro->dados_anamnese, true);
                                            @endphp
                                            @if($anamnese && is_array($anamnese))
                                            <div class="row">
                                                @if(isset($anamnese['idade']))
                                                <div class="col-md-6 mb-2">
                                                    <strong>Idade:</strong> {{ $anamnese['idade'] }} anos
                                                </div>
                                                @endif
                                                @if(isset($anamnese['sexo']))
                                                <div class="col-md-6 mb-2">
                                                    <strong>Sexo:</strong> {{ ucfirst($anamnese['sexo']) }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['medicamentos_uso']) && $anamnese['medicamentos_uso'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Medicamentos em Uso:</strong> {{ $anamnese['medicamentos_uso'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['alergias']) && $anamnese['alergias'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Alergias:</strong> {{ $anamnese['alergias'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['cirurgias_anteriores']) && $anamnese['cirurgias_anteriores'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Cirurgias Anteriores:</strong> {{ $anamnese['cirurgias_anteriores'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['doencas_cronicas']) && $anamnese['doencas_cronicas'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Doenças Crônicas:</strong> {{ $anamnese['doencas_cronicas'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['fumante']))
                                                <div class="col-md-6 mb-2">
                                                    <strong>Fumante:</strong> {{ $anamnese['fumante'] == 'sim' ? 'Sim' : 'Não' }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['alcool']))
                                                <div class="col-md-6 mb-2">
                                                    <strong>Álcool:</strong> {{ ucfirst($anamnese['alcool']) }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['atividade_fisica']) && $anamnese['atividade_fisica'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Atividade Física:</strong> {{ $anamnese['atividade_fisica'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['sintomas_principais']) && $anamnese['sintomas_principais'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Sintomas Principais:</strong> {{ $anamnese['sintomas_principais'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['inicio_sintomas']) && $anamnese['inicio_sintomas'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Início dos Sintomas:</strong> {{ $anamnese['inicio_sintomas'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['intensidade_dor']) && $anamnese['intensidade_dor'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Intensidade da Dor:</strong> {{ $anamnese['intensidade_dor'] }}/10
                                                </div>
                                                @endif
                                                @if(isset($anamnese['observacoes']) && $anamnese['observacoes'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Observações do Paciente:</strong> {{ $anamnese['observacoes'] }}
                                                </div>
                                                @endif
                                                @if(isset($anamnese['exame_fisico']) && $anamnese['exame_fisico'])
                                                <div class="col-md-12 mb-2">
                                                    <strong>Exame Físico:</strong> {{ $anamnese['exame_fisico'] }}
                                                </div>
                                                @endif
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($registro->transcricoes)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-file-audio me-1"></i>Transcrições da Consulta:</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-0">{{ $registro->transcricoes }}</p>
                            </div>
                        </div>
                        @endif

                        @if($registro->retornos_agendados)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-calendar-check me-1"></i>Retornos Agendados:</h6>
                            <div class="alert alert-info">
                                <p class="mb-0">{{ $registro->retornos_agendados }}</p>
                            </div>
                        </div>
                        @endif

                        <!-- Registro SOAP -->
                        @if($registro->soap_record)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-notes-medical me-1"></i>Registro SOAP:</h6>
                            <div class="card">
                                <div class="card-body">
                                    @if($registro->soap_record->subjetivo)
                                    <div class="mb-3">
                                        <h6 class="text-secondary"><i class="fas fa-user-md me-1"></i>Subjetivo:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-0">{{ $registro->soap_record->subjetivo }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($registro->soap_record->objetivo)
                                    <div class="mb-3">
                                        <h6 class="text-secondary"><i class="fas fa-stethoscope me-1"></i>Objetivo:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-0">{{ $registro->soap_record->objetivo }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($registro->soap_record->avaliacao)
                                    <div class="mb-3">
                                        <h6 class="text-secondary"><i class="fas fa-diagnoses me-1"></i>Avaliação:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-0">{{ $registro->soap_record->avaliacao }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($registro->soap_record->plano)
                                    <div class="mb-3">
                                        <h6 class="text-secondary"><i class="fas fa-clipboard-check me-1"></i>Plano:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-0">{{ $registro->soap_record->plano }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    @if($registro->soap_record->observacoes)
                                    <div class="mb-3">
                                        <h6 class="text-secondary"><i class="fas fa-comment-medical me-1"></i>Observações:</h6>
                                        <div class="bg-light p-3 rounded">
                                            <p class="mb-0">{{ $registro->soap_record->observacoes }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="text-muted small">
                                        <i class="fas fa-clock me-1"></i>
                                        Registrado em: {{ $registro->soap_record->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Dados Vitais -->
                        @if($registro->peso || $registro->altura || $registro->pressao_arterial || $registro->temperatura || $registro->frequencia_cardiaca || $registro->saturacao_oxigenio)
                        <div class="mb-3">
                            <h6 class="text-primary"><i class="fas fa-heartbeat me-1"></i>Dados Vitais:</h6>
                            <div class="row">
                                @if($registro->peso)
                                <div class="col-md-3 mb-2">
                                    <div class="bg-light p-2 rounded">
                                        <strong>Peso:</strong> {{ $registro->peso }} kg
                                        @if($registro->imc)
                                        <br><small class="text-muted">(IMC: {{ $registro->imc }})</small>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                @if($registro->altura)
                                <div class="col-md-3 mb-2">
                                    <div class="bg-light p-2 rounded">
                                        <strong>Altura:</strong> {{ $registro->altura }} cm
                                    </div>
                                </div>
                                @endif

                                @if($registro->pressao_arterial)
                                <div class="col-md-3 mb-2">
                                    <div class="bg-light p-2 rounded">
                                        <strong>Pressão:</strong> {{ $registro->pressao_arterial }} mmHg
                                    </div>
                                </div>
                                @endif

                                @if($registro->temperatura)
                                <div class="col-md-3 mb-2">
                                    <div class="bg-light p-2 rounded">
                                        <strong>Temperatura:</strong> {{ $registro->temperatura }}°C
                                    </div>
                                </div>
                                @endif

                                @if($registro->frequencia_cardiaca)
                                <div class="col-md-3 mb-2">
                                    <div class="bg-light p-2 rounded">
                                        <strong>Freq. Cardíaca:</strong> {{ $registro->frequencia_cardiaca }} bpm
                                    </div>
                                </div>
                                @endif

                                @if($registro->saturacao_oxigenio)
                                <div class="col-md-3 mb-2">
                                    <div class="bg-light p-2 rounded">
                                        <strong>Saturação O2:</strong> {{ $registro->saturacao_oxigenio }}%
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Paginação -->
            <div class="pagination-wrapper">
                {{ $historico->links() }}
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h3>Nenhum registro encontrado</h3>
                <p>Você ainda não possui registros em seu histórico clínico.</p>
                <p class="text-muted">Os registros aparecerão aqui após suas consultas médicas.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
