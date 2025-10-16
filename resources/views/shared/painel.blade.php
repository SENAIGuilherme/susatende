@extends('layouts.app')

@section('title', 'Painel - ' . ucfirst($userType))

@section('content')
<div class="painel-container fade-in">
    <div class="painel-header">
        @if($userType === 'admin')
            <h1 class="painel-welcome">Painel Administrativo</h1>
            <p class="painel-subtitle">Bem-vindo, {{ auth()->user()->name }} - SusAtende</p>
        @elseif($userType === 'profissional')
            <h1 class="painel-welcome">Bem-vindo, Dr(a). {{ auth()->user()->name }}!</h1>
            <p class="painel-subtitle">Área do profissional - SusAtende</p>
        @else
            <h1 class="painel-welcome">Bem-vindo, {{ auth()->user()->name }}!</h1>
        @endif
    </div>

    <!-- Card de Informações do Usuário (Admin e Profissional) -->
    @if($userType === 'admin' || $userType === 'profissional')
    <div class="user-info-card">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    @if($userType === 'admin')
                        <i class="fas fa-user-shield"></i> Meus Dados
                    @else
                        <i class="fas fa-user-md"></i> Meus Dados
                    @endif
                </h3>
            </div>
            <div class="card-body">
                <div class="user-info-grid">
                    <div class="info-item">
                        <strong>Nome:</strong>
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                    <div class="info-item">
                        <strong>E-mail:</strong>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                    @if($userType === 'admin')
                        <div class="info-item">
                            <strong>Tipo de Usuário:</strong>
                            <span class="badge badge-danger">Administrador</span>
                        </div>
                    @elseif($userType === 'profissional' && auth()->user()->profissional)
                        <div class="info-item">
                            <strong>CPF:</strong>
                            <span>{{ auth()->user()->profissional->cpf }}</span>
                        </div>
                        @if(auth()->user()->profissional->phone)
                        <div class="info-item">
                            <strong>Telefone:</strong>
                            <span>{{ auth()->user()->profissional->phone }}</span>
                        </div>
                        @endif
                        @if(auth()->user()->profissional->registro_profissional)
                        <div class="info-item">
                            <strong>Registro Profissional:</strong>
                            <span>{{ auth()->user()->profissional->registro_profissional }}</span>
                        </div>
                        @endif
                        @if(auth()->user()->profissional->especialidade)
                        <div class="info-item">
                            <strong>Especialidade:</strong>
                            <span>{{ auth()->user()->profissional->especialidade->nome }}</span>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Botão de Destaque para Agendamento (Paciente) -->
    @if($userType === 'paciente')
    <div class="painel-section">
        <div class="highlight-button-container">
            <a href="{{ route('paciente.consultas.agendar') }}" class="btn-highlight-schedule">
                <div class="highlight-button-content">
                    <div class="highlight-icon">
                        <i class="fas fa-calendar-plus"></i>
                    </div>
                    <div class="highlight-text">
                        <h3 class="highlight-title">Agendar Nova Consulta</h3>
                        <p class="highlight-description">Encontre especialistas e agende sua consulta de forma rápida e fácil</p>
                    </div>
                    <div class="highlight-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
    @endif

    <!-- Seção de Agenda do Dia (Profissional) -->
    @if($userType === 'profissional')
    <div class="painel-section">
        <h2 class="section-title">Agenda do Dia</h2>
        <div class="mobile-action-grid">
            <a href="{{ route('profissional.agenda') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Consultas Hoje</h4>
                        <p class="action-description">@if(isset($consultasHoje) && $consultasHoje->count() > 0) {{ $consultasHoje->count() }} consulta(s) agendada(s) @else Nenhuma consulta hoje @endif</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    @endif

    <!-- Seção de Estatísticas -->
    @if($userType === 'admin' || $userType === 'profissional')
    <div class="painel-section">
        <h2 class="section-title">
            @if($userType === 'admin')
                Estatísticas do Sistema
            @else
                Estatísticas
            @endif
        </h2>
        <div class="mobile-action-grid">
            @if($userType === 'admin')
                <div class="action-card-mobile">
                    <div class="card-body-mobile">
                        <div class="action-icon-mobile">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">{{ $totalUsers ?? 0 }}</h4>
                            <p class="action-description">Total de Usuários</p>
                        </div>
                    </div>
                </div>

                <div class="action-card-mobile">
                    <div class="card-body-mobile">
                        <div class="action-icon-mobile">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">{{ $totalPacientes ?? 0 }}</h4>
                            <p class="action-description">Pacientes</p>
                        </div>
                    </div>
                </div>

                <div class="action-card-mobile">
                    <div class="card-body-mobile">
                        <div class="action-icon-mobile">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">{{ $totalprofissionais ?? 0 }}</h4>
                            <p class="action-description">profissionais</p>
                        </div>
                    </div>
                </div>

                <div class="action-card-mobile">
                    <div class="card-body-mobile">
                        <div class="action-icon-mobile">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">{{ $totalAdmins ?? 0 }}</h4>
                            <p class="action-description">Administradores</p>
                        </div>
                    </div>
                </div>
            @elseif($userType === 'profissional')
                <div class="action-card-mobile">
                    <div class="card-body-mobile">
                        <div class="action-icon-mobile">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">0</h4>
                            <p class="action-description">Consultas Hoje</p>
                        </div>
                    </div>
                </div>

                <div class="action-card-mobile">
                    <div class="card-body-mobile">
                        <div class="action-icon-mobile">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">0</h4>
                            <p class="action-description">Pacientes Atendidos</p>
                        </div>
                    </div>
                </div>

                <div class="action-card-mobile">
                    <div class="card-body-mobile">
                        <div class="action-icon-mobile">
                            <i class="fas fa-prescription-bottle-alt"></i>
                        </div>
                        <div class="action-content">
                            <h4 class="action-title">0</h4>
                            <p class="action-description">Receitas Emitidas</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Seção de Ações Rápidas (Paciente) -->
    @if($userType === 'paciente')
    <div class="painel-section">
        <div class="mobile-action-grid">
            <a href="{{ route('paciente.consultas.historico') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Minhas Consultas</h4>
                        <p class="action-description">Visualize e agende suas consultas</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('paciente.historico-clinico') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Histórico Clínico</h4>
                        <p class="action-description">Consulte seu histórico de atendimentos</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('paciente.prescricoes') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Prescrições</h4>
                        <p class="action-description">Veja suas prescrições médicas</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('paciente.exames') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-vial"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Exames</h4>
                        <p class="action-description">Acompanhe seus exames</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('paciente.search-professionals') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Procurar Especialidade</h4>
                        <p class="action-description">Encontre profissionais</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('notificacoes.index') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Notificações</h4>
                        <p class="action-description">Veja avisos importantes</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('paciente.profile.edit') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Editar Perfil</h4>
                        <p class="action-description">Atualize suas informações</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    @endif

    <!-- Seção de Atendimento (Profissional) -->
    @if($userType === 'profissional')
    <div class="painel-section">
        <h2 class="section-title">Atendimento</h2>
        <div class="mobile-action-grid">
            <a href="{{ route('profissional.agenda') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Minha Agenda</h4>
                        <p class="action-description">Visualize e gerencie sua agenda</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('profissional.consultas') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Consultas</h4>
                        <p class="action-description">Histórico de consultas realizadas</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Seção de Gestão (Profissional) -->
    <div class="painel-section">
        <h2 class="section-title">Gestão</h2>
        <div class="mobile-action-grid">
            <a href="{{ route('profissional.bloqueios.index') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Solicitar Bloqueio</h4>
                        <p class="action-description">Bloqueie horários na agenda</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('notificacoes.index') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Notificações</h4>
                        <p class="action-description">Veja avisos importantes</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('profissional.profile.edit') }}" class="action-card-mobile">
                <div class="card-body-mobile">
                    <div class="action-icon-mobile">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="action-content">
                        <h4 class="action-title">Editar Perfil</h4>
                        <p class="action-description">Atualize suas informações</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
    @endif
</div>
@endsection

