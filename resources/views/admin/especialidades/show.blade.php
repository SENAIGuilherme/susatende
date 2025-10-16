@extends('layouts.app')

@section('title', 'Visualizar Especialidade - Administrador')

@section('content')
<div class="detail-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Detalhes da Especialidade</h2>
            <div class="header-actions">
                <a href="{{ route('admin.especialidades.edit', $especialidade) }}" class="btn btn-warning">
                    ✏️ Editar
                </a>
                <a href="{{ route('admin.especialidades.index') }}" class="btn btn-secondary">
                    ← Voltar à Lista
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-section">
                    <h3>Informações Básicas</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Nome:</strong>
                            <span>{{ $especialidade->nome }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Status:</strong>
                            <span class="badge {{ $especialidade->ativo ? 'badge-success' : 'badge-danger' }}">
                                {{ $especialidade->ativo ? 'Ativa' : 'Inativa' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if($especialidade->descricao)
                <div class="detail-section">
                    <h3>Descrição</h3>
                    <div class="description-box">
                        <p>{{ $especialidade->descricao }}</p>
                    </div>
                </div>
                @endif

                <div class="detail-section">
                    <h3>Informações do Sistema</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>ID:</strong>
                            <span>#{{ $especialidade->id }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Data de Criação:</strong>
                            <span>{{ $especialidade->created_at->format('d/m/Y H:i:s') }}</span>
                        </div>
                        <div class="info-item">
                            <strong>Última Atualização:</strong>
                            <span>{{ $especialidade->updated_at->format('d/m/Y H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="action-section">
                <h3>Ações</h3>
                <div class="action-buttons">
                    <a href="{{ route('admin.especialidades.edit', $especialidade) }}" class="btn btn-warning">
                        ✏️ Editar Especialidade
                    </a>
                    <form action="{{ route('admin.especialidades.destroy', $especialidade) }}" method="POST" class="form-inline" onsubmit="return confirm('Tem certeza que deseja excluir esta especialidade? Esta ação não pode ser desfeita.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            🗑️ Excluir Especialidade
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
