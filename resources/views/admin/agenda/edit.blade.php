@extends('layouts.app')

@section('title', 'Editar Agenda - Administrador')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Editar Agenda</h2>
            <div class="header-actions">
                <a href="{{ route('admin.agenda.show', $agenda) }}" class="btn btn-info">
                    <i class="fas fa-eye"></i> Visualizar
                </a>
                <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar à Lista
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Editando agenda de:</strong> {{ $agenda->profissional->user->name }}
            </div>

            <form action="{{ route('admin.agenda.update', $agenda) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="profissional_id">profissional *</label>
                        <select name="profissional_id" id="profissional_id" class="form-control @error('profissional_id') is-invalid @enderror" required>
                            <option value="">Selecione um profissional</option>
                            @foreach($profissionais as $profissional)
                            <option value="{{ $profissional->id }}" {{ (old('profissional_id', $agenda->profissional_id) == $profissional->id) ? 'selected' : '' }}>
                                {{ $profissional->user->name }} - {{ $profissional->user->email }}
                            </option>
                            @endforeach
                        </select>
                        @error('profissional_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label>Dias da Semana *</label>
                        <div class="checkbox-group">
                            @php
                            $diasSemana = [
                            0 => 'Domingo',
                            1 => 'Segunda-feira',
                            2 => 'Terça-feira',
                            3 => 'Quarta-feira',
                            4 => 'Quinta-feira',
                            5 => 'Sexta-feira',
                            6 => 'Sábado'
                            ];
                            $oldDias = old('dias_semana', $agenda->dias_semana ?? []);
                            @endphp
                            @foreach($diasSemana as $numero => $nome)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="dias_semana[]" id="dia_{{ $numero }}" value="{{ $numero }}" {{ in_array($numero, $oldDias) ? 'checked' : '' }}>
                                <label class="form-check-label" for="dia_{{ $numero }}">{{ $nome }}</label>
                            </div>
                            @endforeach
                        </div>
                        @error('dias_semana')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="horario_inicio">Horário de Início *</label>
                        <input type="time" name="horario_inicio" id="horario_inicio" class="form-control @error('horario_inicio') is-invalid @enderror" value="{{ old('horario_inicio', $agenda->horario_inicio ? $agenda->horario_inicio->format('H:i') : '') }}" required>
                        @error('horario_inicio')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="horario_fim">Horário de Fim *</label>
                        <input type="time" name="horario_fim" id="horario_fim" class="form-control @error('horario_fim') is-invalid @enderror" value="{{ old('horario_fim', $agenda->horario_fim ? $agenda->horario_fim->format('H:i') : '') }}" required>
                        @error('horario_fim')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="duracao_consulta">Duração da Consulta (minutos) *</label>
                        <input type="number" name="duracao_consulta" id="duracao_consulta" class="form-control @error('duracao_consulta') is-invalid @enderror" value="{{ old('duracao_consulta', $agenda->duracao_consulta) }}" min="15" max="180" required>
                        <small class="form-text text-muted">Entre 15 e 180 minutos</small>
                        @error('duracao_consulta')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="intervalo_entre_consultas">Intervalo Entre Consultas (minutos)</label>
                        <input type="number" name="intervalo_entre_consultas" id="intervalo_entre_consultas" class="form-control @error('intervalo_entre_consultas') is-invalid @enderror" value="{{ old('intervalo_entre_consultas', $agenda->intervalo_entre_consultas) }}" min="0" max="60">
                        <small class="form-text text-muted">Máximo 60 minutos</small>
                        @error('intervalo_entre_consultas')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="inicio_pausa">Início da Pausa (opcional)</label>
                        <input type="time" name="inicio_pausa" id="inicio_pausa" class="form-control @error('inicio_pausa') is-invalid @enderror" value="{{ old('inicio_pausa', $agenda->inicio_pausa ? $agenda->inicio_pausa->format('H:i') : '') }}">
                        @error('inicio_pausa')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="fim_pausa">Fim da Pausa (opcional)</label>
                        <input type="time" name="fim_pausa" id="fim_pausa" class="form-control @error('fim_pausa') is-invalid @enderror" value="{{ old('fim_pausa', $agenda->fim_pausa ? $agenda->fim_pausa->format('H:i') : '') }}">
                        @error('fim_pausa')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="data_inicio">Data de Início *</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control @error('data_inicio') is-invalid @enderror" value="{{ old('data_inicio', $agenda->data_inicio ? $agenda->data_inicio->format('Y-m-d') : '') }}" required>
                        @error('data_inicio')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="data_fim">Data de Fim (opcional)</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control @error('data_fim') is-invalid @enderror" value="{{ old('data_fim', $agenda->data_fim ? $agenda->data_fim->format('Y-m-d') : '') }}">
                        <small class="form-text text-muted">Deixe em branco para agenda indefinida</small>
                        @error('data_fim')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="ativo" id="ativo" value="1" {{ old('ativo', $agenda->ativo) ? 'checked' : '' }}>
                            <label class="form-check-label" for="ativo">
                                Agenda ativa
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar Agenda
                    </button>
                    <a href="{{ route('admin.agenda.show', $agenda) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> Visualizar
                    </a>
                    <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Card com informações adicionais -->
    <div class="card mt-4">
        <div class="card-header">
            <h4 class="card-title">📊 Informações da Agenda Atual</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Configuração Atual:</h6>
                    <ul class="list-unstyled">
                        <li><strong>Dias:</strong> {{ $agenda->getDiasSemanaLegivel() }}</li>
                        <li><strong>Horário:</strong> {{ $agenda->horario_inicio->format('H:i') }} - {{ $agenda->horario_fim->format('H:i') }}</li>
                        <li><strong>Duração:</strong> {{ $agenda->duracao_consulta }}min</li>
                        <li><strong>Intervalo:</strong> {{ $agenda->intervalo_entre_consultas }}min</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Status:</h6>
                    <ul class="list-unstyled">
                        <li><strong>Status:</strong>
                            @if($agenda->ativo)
                            <span class="badge badge-success">Ativa</span>
                            @else
                            <span class="badge badge-danger">Inativa</span>
                            @endif
                        </li>
                        <li><strong>Válida:</strong>
                            @if($agenda->isValidaEm(now()))
                            <span class="badge badge-success">Sim</span>
                            @else
                            <span class="badge badge-warning">Não</span>
                            @endif
                        </li>
                        <li><strong>Criada em:</strong> {{ $agenda->created_at->format('d/m/Y') }}</li>
                        <li><strong>Atualizada em:</strong> {{ $agenda->updated_at->format('d/m/Y') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')

@endsection

@section('scripts')
@endsection

