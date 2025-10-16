@extends('layouts.app')

@section('title', 'Especialidades - Administrador')

@section('content')
<div class="list-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Lista de Especialidades</h2>
            <div class="header-actions">
                <a href="{{ route('admin.especialidades.create') }}" class="btn btn-primary">
                    + Nova Especialidade
                </a>
                <a href="{{ route('admin.painel') }}" class="btn btn-secondary">
                    ← Voltar
                </a>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if($especialidades->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Status</th>
                            <th>Data de Criação</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($especialidades as $especialidade)
                        <tr>
                            <td>{{ $especialidade->nome }}</td>
                            <td>{{ Str::limit($especialidade->descricao, 50) ?? 'Sem descrição' }}</td>
                            <td>
                                <span class="badge {{ $especialidade->ativo ? 'badge-success' : 'badge-danger' }}">
                                    {{ $especialidade->ativo ? 'Ativa' : 'Inativa' }}
                                </span>
                            </td>
                            <td>{{ $especialidade->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.especialidades.show', $especialidade) }}" class="btn btn-sm btn-info" title="Visualizar">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.especialidades.edit', $especialidade) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.especialidades.destroy', $especialidade) }}" method="POST" class="form-inline" onsubmit="return confirm('Tem certeza que deseja excluir esta especialidade?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrapper">
                {{ $especialidades->links() }}
            </div>
            @else
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h3>Nenhuma especialidade cadastrada</h3>
                <p>Comece criando a primeira especialidade do sistema.</p>
                <a href="{{ route('admin.especialidades.create') }}" class="btn btn-primary">
                    + Criar Primeira Especialidade
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
