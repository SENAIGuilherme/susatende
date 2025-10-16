@extends('layouts.app')

@section('title', 'Meu Perfil')

@section('content')
<div class="painel-container fade-in">
    <div class="painel-header">
        <h1 class="painel-welcome">Meu Perfil</h1>
        <p class="painel-subtitle">Visualize todas as suas informações cadastradas no sistema</p>
    </div>

    <!-- Informações Básicas do Usuário -->
    <div class="user-info-card">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user"></i> Dados Básicos
                </h3>
            </div>
            <div class="card-body">
                <div class="user-info-grid">
                    <div class="info-item">
                        <strong>Nome:</strong>
                        <span>{{ $userInfo['user']->name }}</span>
                    </div>
                    <div class="info-item">
                        <strong>E-mail:</strong>
                        <span>{{ $userInfo['user']->email }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Tipo de Usuário:</strong>
                        <span class="badge 
                            @if($userInfo['user']->administrador) badge-danger
                            @elseif($userInfo['user']->profissional) badge-primary
                            @else badge-success
                            @endif">
                            @if($userInfo['user']->administrador) Administrador
                            @elseif($userInfo['user']->profissional) Profissional
                            @else Paciente
                            @endif
                        </span>
                    </div>
                    <div class="info-item">
                        <strong>Data de Cadastro:</strong>
                        <span>{{ $userInfo['user']->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Última Atualização:</strong>
                        <span>{{ $userInfo['user']->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>E-mail Verificado:</strong>
                        <span class="badge {{ $userInfo['user']->email_verified_at ? 'badge-success' : 'badge-warning' }}">
                            {{ $userInfo['user']->email_verified_at ? 'Verificado' : 'Não Verificado' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informações Específicas do Paciente -->
    @if($userInfo['user']->paciente && isset($userInfo['paciente']))
    <div class="user-info-card">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-injured"></i> Dados do Paciente
                </h3>
            </div>
            <div class="card-body">
                <div class="user-info-grid">
                    <div class="info-item">
                        <strong>CPF:</strong>
                        <span>{{ $userInfo['paciente']->cpf }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Data de Nascimento:</strong>
                        <span>{{ \Carbon\Carbon::parse($userInfo['paciente']->data_nascimento)->format('d/m/Y') }}</span>
                    </div>
                    <div class="info-item">
                        <strong>Idade:</strong>
                        <span>{{ \Carbon\Carbon::parse($userInfo['paciente']->data_nascimento)->age }} anos</span>
                    </div>
                    @if($userInfo['paciente']->phone)
                    <div class="info-item">
                        <strong>Telefone:</strong>
                        <span>{{ $userInfo['paciente']->phone }}</span>
                    </div>
                    @endif
                    @if($userInfo['paciente']->endereco)
                    <div class="info-item">
                        <strong>Endereço:</strong>
                        <span>{{ $userInfo['paciente']->endereco }}</span>
                    </div>
                    @endif
                    @if($userInfo['paciente']->cartao_sus)
                    <div class="info-item">
                        <strong>Cartão SUS:</strong>
                        <span>{{ $userInfo['paciente']->cartao_sus }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Informações Específicas do Profissional -->
    @if($userInfo['user']->profissional && isset($userInfo['profissional']))
    <div class="user-info-card">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-md"></i> Dados do Profissional
                </h3>
            </div>
            <div class="card-body">
                <div class="user-info-grid">
                    <div class="info-item">
                        <strong>CPF:</strong>
                        <span>{{ $userInfo['profissional']->cpf }}</span>
                    </div>
                    @if($userInfo['profissional']->phone)
                    <div class="info-item">
                        <strong>Telefone:</strong>
                        <span>{{ $userInfo['profissional']->phone }}</span>
                    </div>
                    @endif
                    @if($userInfo['profissional']->registro_profissional)
                    <div class="info-item">
                        <strong>Registro Profissional:</strong>
                        <span>{{ $userInfo['profissional']->registro_profissional }}</span>
                    </div>
                    @endif
                    @if($userInfo['profissional']->especialidade)
                    <div class="info-item">
                        <strong>Especialidade:</strong>
                        <span class="badge badge-info">{{ $userInfo['profissional']->especialidade->nome }}</span>
                    </div>
                    @endif
                    @if($userInfo['profissional']->descricao)
                    <div class="info-item full-width">
                        <strong>Descrição Profissional:</strong>
                        <span>{{ $userInfo['profissional']->descricao }}</span>
                    </div>
                    @endif
                    <div class="info-item">
                        <strong>Status:</strong>
                        <span class="badge {{ $userInfo['profissional']->ativo ? 'badge-success' : 'badge-danger' }}">
                            {{ $userInfo['profissional']->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Informações Específicas do Administrador -->
    @if($userInfo['user']->administrador && isset($userInfo['administrador']))
    <div class="user-info-card">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-shield"></i> Dados do Administrador
                </h3>
            </div>
            <div class="card-body">
                <div class="user-info-grid">
                    @if($userInfo['administrador']->cpf)
                    <div class="info-item">
                        <strong>CPF:</strong>
                        <span>{{ $userInfo['administrador']->cpf }}</span>
                    </div>
                    @endif
                    @if($userInfo['administrador']->telefone)
                    <div class="info-item">
                        <strong>Telefone:</strong>
                        <span>{{ $userInfo['administrador']->telefone }}</span>
                    </div>
                    @endif
                    @if($userInfo['administrador']->cargo)
                    <div class="info-item">
                        <strong>Cargo:</strong>
                        <span class="badge badge-primary">{{ $userInfo['administrador']->cargo }}</span>
                    </div>
                    @endif
                    @if($userInfo['administrador']->departamento)
                    <div class="info-item">
                        <strong>Departamento:</strong>
                        <span>{{ $userInfo['administrador']->departamento }}</span>
                    </div>
                    @endif
                    <div class="info-item">
                        <strong>Status:</strong>
                        <span class="badge {{ $userInfo['administrador']->ativo ? 'badge-success' : 'badge-danger' }}">
                            {{ $userInfo['administrador']->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Ações Disponíveis -->
    <div class="user-info-card">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-cogs"></i> Ações
                </h3>
            </div>
            <div class="card-body">
                <div class="action-buttons">
                    @if($userInfo['user']->administrador)
                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Editar Perfil
                        </a>
                        <a href="{{ route('admin.painel') }}" class="btn btn-secondary">
                            <i class="fas fa-tachometer-alt"></i> Voltar ao Painel
                        </a>
                    @elseif($userInfo['user']->profissional)
                        <a href="{{ route('profissional.profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Editar Perfil
                        </a>
                        <a href="{{ route('profissional.painel') }}" class="btn btn-secondary">
                            <i class="fas fa-tachometer-alt"></i> Voltar ao Painel
                        </a>
                    @else
                        <a href="{{ route('paciente.profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Editar Perfil
                        </a>
                        <a href="{{ route('paciente.painel') }}" class="btn btn-secondary">
                            <i class="fas fa-tachometer-alt"></i> Voltar ao Painel
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    padding: 0.75rem;
    background: #f8f9fa;
    border-radius: 0.5rem;
    border-left: 4px solid #2563eb;
}

.info-item.full-width {
    grid-column: 1 / -1;
}

.info-item strong {
    color: #374151;
    font-size: 0.875rem;
    font-weight: 600;
}

.info-item span {
    color: #1f2937;
    font-size: 0.95rem;
}

.badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-success {
    background: #dcfce7;
    color: #166534;
}

.badge-danger {
    background: #fee2e2;
    color: #dc2626;
}

.badge-primary {
    background: #dbeafe;
    color: #1d4ed8;
}

.badge-info {
    background: #e0f2fe;
    color: #0284c7;
}

.badge-warning {
    background: #fef3c7;
    color: #d97706;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.action-buttons .btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary {
    background: #2563eb;
    color: white;
}

.btn-primary:hover {
    background: #1d4ed8;
}

.btn-secondary {
    background: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background: #4b5563;
}

@media (max-width: 768px) {
    .user-info-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-buttons .btn {
        justify-content: center;
    }
}
</style>
@endsection
