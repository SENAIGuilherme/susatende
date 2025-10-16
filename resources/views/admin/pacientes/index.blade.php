@extends('layouts.app')

@section('title', 'Listar Pacientes - Administrador')

@section('content')
<div class="list-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Lista de Pacientes</h2>
            <div class="header-actions">
                <a href="{{ route('admin.painel') }}" class="btn btn-secondary">
                    ← Voltar
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($pacientes->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>Data de Nascimento</th>
                            <th>Data de Cadastro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacientes as $paciente)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <strong>{{ $paciente->user->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $paciente->user->email }}</td>
                            <td>{{ $paciente->user->cpf }}</td>
                            <td>{{ $paciente->user->phone ?? '-' }}</td>
                            <td>
                                @if($paciente->user->birth_date)
                                {{ \Carbon\Carbon::parse($paciente->user->birth_date)->format('d/m/Y') }}
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $paciente->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.pacientes.edit', $paciente->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <form method="POST" action="{{ route('admin.pacientes.destroy', $paciente->id) }}"
                                        class="inline-block"
                                        onsubmit="return confirm('Tem certeza que deseja excluir este paciente?')">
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

            @if($pacientes->hasPages())
            <div class="pagination-wrapper">
                {{ $pacientes->links() }}
            </div>
            @endif
            @else
            <div class="empty-state">
                <div class="empty-icon">👥</div>
                <h3>Nenhum paciente cadastrado</h3>
                <p>Ainda não há pacientes cadastrados no sistema.</p>
                <a href="{{ route('register') }}" class="btn btn-primary">
                    Ir para Cadastro de Pacientes
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
