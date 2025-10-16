@extends('layouts.app')

@section('title', 'Nova Especialidade - Administrador')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Nova Especialidade</h2>
            <div class="header-actions">
                <a href="{{ route('admin.especialidades.index') }}" class="btn btn-secondary">
                    ← Voltar à Lista
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.especialidades.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nome" class="form-label">Nome da Especialidade *</label>
                    <input type="text"
                        class="form-control @error('nome') is-invalid @enderror"
                        id="nome"
                        name="nome"
                        value="{{ old('nome') }}"
                        placeholder="Ex: Cardiologia, Pediatria, Dermatologia"
                        required>
                    @error('nome')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea class="form-control @error('descricao') is-invalid @enderror"
                        id="descricao"
                        name="descricao"
                        rows="4"
                        placeholder="Descreva brevemente esta especialidade médica...">{{ old('descricao') }}</textarea>
                    @error('descricao')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox"
                            class="form-check-input"
                            id="ativo"
                            name="ativo"
                            value="1"
                            {{ old('ativo', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="ativo">
                            Especialidade ativa
                        </label>
                    </div>
                    <small class="form-text text-muted">
                        Especialidades inativas não aparecerão nas opções de cadastro.
                    </small>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 Salvar Especialidade
                    </button>
                    <a href="{{ route('admin.especialidades.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
