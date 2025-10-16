@extends('layouts.app')

@section('title', 'Listar Administradores - Administrador')

@section('content')
<div class="list-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Lista de Administradores</h2>
            <div class="header-actions">
                <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
                    + Novo Administrador
                </a>
                <a href="{{ route('invite.generate.admin') }}" class="btn btn-success">
                    <i class="fas fa-link"></i> Gerar Link de Convite
                </a>
                <a href="{{ route('admin.painel') }}" class="btn btn-secondary">
                    ← Voltar
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($admins->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>Data de Cadastro</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $admin)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <strong>{{ $admin->name }}</strong>
                                    @if($admin->id === auth()->id())
                                    <span class="badge badge-info">Você</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->cpf }}</td>
                            <td>{{ $admin->phone ?? '-' }}</td>
                            <td>{{ $admin->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge badge-primary">Ativo</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    @if($admin->id !== auth()->id())
                                    <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn btn-sm btn-info" title="Editar">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Tem certeza que deseja excluir este administrador?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                            <i class="fas fa-trash"></i> Excluir
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-muted">Você mesmo</span>
                                    <small class="d-block text-muted">Use "Editar Perfil"</small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($admins->hasPages())
            <div class="pagination-wrapper">
                {{ $admins->links() }}
            </div>
            @endif
            @else
            <div class="empty-state">
                <div class="empty-icon">👤</div>
                <h3>Nenhum administrador encontrado</h3>
                <p>Erro: Deveria haver pelo menos um administrador no sistema.</p>
                <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
                    Cadastrar Administrador
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="alert alert-warning">
        <strong>Atenção:</strong> Administradores têm acesso total ao sistema. Seja cuidadoso ao gerenciar essas contas.
    </div>
</div>
@endsection
