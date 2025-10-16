@extends('layouts.app')

@section('title', 'Listar profissionais - Administrador')

@section('content')
<div class="list-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Lista de profissionais</h2>
            <div class="header-actions">
                <a href="{{ route('admin.profissionais.create') }}" class="btn btn-primary">
                    + Novo profissional
                </a>
                <a href="{{ route('invite.generate.professional') }}" class="btn btn-success">
                    <i class="fas fa-link"></i> Gerar Link de Convite
                </a>
                <a href="{{ route('admin.painel') }}" class="btn btn-secondary">
                    ← Voltar
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($profissionais->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>Data de Cadastro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($profissionais as $profissional)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <strong>{{ $profissional->user->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $profissional->user->email }}</td>
                            <td>{{ $profissional->user->cpf }}</td>
                            <td>{{ $profissional->user->phone ?? '-' }}</td>
                            <td>{{ $profissional->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.profissionais.edit', $profissional->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form method="POST" action="{{ route('admin.profissionais.destroy', $profissional->id) }}"
                                        class="inline-block"
                                        onsubmit="return confirm('Tem certeza que deseja excluir este profissional?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Excluir
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($profissionais->hasPages())
            <div class="pagination-wrapper">
                {{ $profissionais->links() }}
            </div>
            @endif
            @else
            <div class="empty-state">
                <div class="empty-icon">👨‍⚕️</div>
                <h3>Nenhum profissional cadastrado</h3>
                <p>Ainda não há profissionais cadastrados no sistema.</p>
                <a href="{{ route('admin.profissionais.create') }}" class="btn btn-primary">
                    Cadastrar Primeiro profissional
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

