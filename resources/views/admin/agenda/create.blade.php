@extends('layouts.app')

@section('title', 'Nova Agenda - Administrador')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Criar Nova Agenda</h2>
            <div class="header-actions">
                <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
                    ← Voltar à Lista
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.agenda.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <label for="profissional_id">profissional *</label>
                        <select name="profissional_id" id="profissional_id" class="form-control @error('profissional_id') is-invalid @enderror" required>
                            <option value="">Selecione um profissional</option>
                            @foreach($profissionais as $profissional)
                            <option value="{{ $profissional->id }}" {{ old('profissional_id') == $profissional->id ? 'selected' : '' }}>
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
                            $oldDias = old('dias_semana', []);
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
                        <input type="time" name="horario_inicio" id="horario_inicio" class="form-control @error('horario_inicio') is-invalid @enderror" value="{{ old('horario_inicio', '08:00') }}" required>
                        @error('horario_inicio')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="horario_fim">Horário de Fim *</label>
                        <input type="time" name="horario_fim" id="horario_fim" class="form-control @error('horario_fim') is-invalid @enderror" value="{{ old('horario_fim', '17:00') }}" required>
                        @error('horario_fim')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="duracao_consulta">Duração da Consulta (minutos) *</label>
                        <input type="number" name="duracao_consulta" id="duracao_consulta" class="form-control @error('duracao_consulta') is-invalid @enderror" value="{{ old('duracao_consulta', 30) }}" min="15" max="180" required>
                        <small class="form-text text-muted">Entre 15 e 180 minutos</small>
                        @error('duracao_consulta')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="intervalo_entre_consultas">Intervalo Entre Consultas (minutos)</label>
                        <input type="number" name="intervalo_entre_consultas" id="intervalo_entre_consultas" class="form-control @error('intervalo_entre_consultas') is-invalid @enderror" value="{{ old('intervalo_entre_consultas', 5) }}" min="0" max="60">
                        <small class="form-text text-muted">Máximo 60 minutos</small>
                        @error('intervalo_entre_consultas')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="inicio_pausa">Início da Pausa (opcional)</label>
                        <input type="time" name="inicio_pausa" id="inicio_pausa" class="form-control @error('inicio_pausa') is-invalid @enderror" value="{{ old('inicio_pausa') }}">
                        @error('inicio_pausa')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="fim_pausa">Fim da Pausa (opcional)</label>
                        <input type="time" name="fim_pausa" id="fim_pausa" class="form-control @error('fim_pausa') is-invalid @enderror" value="{{ old('fim_pausa') }}">
                        @error('fim_pausa')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="data_inicio">Data de Início *</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control @error('data_inicio') is-invalid @enderror" value="{{ old('data_inicio', date('Y-m-d')) }}" required>
                        @error('data_inicio')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="data_fim">Data de Fim (opcional)</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control @error('data_fim') is-invalid @enderror" value="{{ old('data_fim') }}">
                        <small class="form-text text-muted">Deixe em branco para agenda indefinida</small>
                        @error('data_fim')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="ativo" id="ativo" value="1" {{ old('ativo', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="ativo">
                                Agenda ativa
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 Salvar Agenda
                    </button>
                    <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')

@endsection

@section('scripts')
@endsection

