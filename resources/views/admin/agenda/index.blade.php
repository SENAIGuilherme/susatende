@extends('layouts.app')

@section('title', 'Gerenciar Agendas - Administrador')

@section('content')
<div class="list-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Gerenciar Agendas dos Profissionais</h2>
            <div class="header-actions">
                <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary">
                    + Nova Agenda
                </a>
                <a href="{{ route('admin.painel') }}" class="btn btn-secondary">
                    ← Voltar
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($agendas->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Profissional</th>
                            <th>Dias da Semana</th>
                            <th>Horário</th>
                            <th>Duração Consulta</th>
                            <th>Status</th>
                            <th>Validade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($agendas as $agenda)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <strong>{{ $agenda->profissional->user->name }}</strong>
                                    <small class="text-muted d-block">{{ $agenda->profissional->user->email }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $agenda->getDiasSemanaLegivel() }}</span>
                            </td>
                            <td>
                                <strong>{{ $agenda->horario_inicio->format('H:i') }} - {{ $agenda->horario_fim->format('H:i') }}</strong>
                                @if($agenda->inicio_pausa && $agenda->fim_pausa)
                                <small class="text-muted d-block">Pausa: {{ $agenda->inicio_pausa->format('H:i') }} - {{ $agenda->fim_pausa->format('H:i') }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ $agenda->duracao_consulta }}min</span>
                                @if($agenda->intervalo_entre_consultas > 0)
                                <small class="text-muted d-block">Intervalo: {{ $agenda->intervalo_entre_consultas }}min</small>
                                @endif
                            </td>
                            <td>
                                @if($agenda->ativo)
                                <span class="badge badge-success">Ativa</span>
                                @else
                                <span class="badge badge-danger">Inativa</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    De: {{ $agenda->data_inicio->format('d/m/Y') }}<br>
                                    @if($agenda->data_fim)
                                    Até: {{ $agenda->data_fim->format('d/m/Y') }}
                                    @else
                                    Até: Indefinido
                                    @endif
                                </small>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.agenda.show', $agenda) }}" class="btn btn-sm btn-info" title="Visualizar">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.agenda.edit', $agenda) }}" class="btn btn-sm btn-warning" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.agenda.toggle-status', $agenda) }}" method="POST" class="inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $agenda->ativo ? 'btn-secondary' : 'btn-success' }}" title="{{ $agenda->ativo ? 'Desativar' : 'Ativar' }}">
                                            <i class="fas {{ $agenda->ativo ? 'fa-pause' : 'fa-play' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.agenda.destroy', $agenda) }}" method="POST" class="inline-form" onsubmit="return confirm('Tem certeza que deseja excluir esta agenda?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                            <i class="fas fa-trash"></i>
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
                {{ $agendas->links() }}
            </div>
            @else
            <div class="empty-state">
                <h3>Nenhuma agenda cadastrada</h3>
                <p>Comece criando a primeira agenda para um profissional.</p>
                <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary">
                    + Criar Primeira Agenda
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')

@endsection
