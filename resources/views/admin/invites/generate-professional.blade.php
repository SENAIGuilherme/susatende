@extends('layouts.app')

@section('title', 'Gerar Link de Convite - Profissional')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Gerar Link de Convite para Profissional</h2>
            <div class="header-actions">
                <a href="{{ route('admin.profissionais.index') }}" class="btn btn-secondary">
                    ← Voltar à Lista
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Como funciona:</strong> Você pode gerar um link temporário que permitirá ao profissional criar sua própria conta. O link terá validade de 7 dias e só poderá ser usado uma vez.
            </div>

            <form method="POST" action="{{ route('invite.store.professional') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label-with-icon">
                        <i class="fas fa-envelope"></i>
                        E-mail do Profissional *
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input @error('email') error @enderror"
                        value="{{ old('email') }}"
                        required
                        placeholder="Digite o e-mail do profissional">
                    @error('email')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                    <small class="form-help">O link de convite será enviado para este e-mail</small>
                </div>

                <div class="form-group">
                    <label for="name" class="form-label-with-icon">
                        <i class="fas fa-user"></i>
                        Nome do Profissional (Opcional)
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input @error('name') error @enderror"
                        value="{{ old('name') }}"
                        placeholder="Nome completo (será pré-preenchido no cadastro)">
                    @error('name')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="especialidade_id" class="form-label-with-icon">
                        <i class="fas fa-stethoscope"></i>
                        Especialidade (Opcional)
                    </label>
                    <select
                        id="especialidade_id"
                        name="especialidade_id"
                        class="form-input @error('especialidade_id') error @enderror">
                        <option value="">Selecione uma especialidade</option>
                        @foreach($especialidades as $especialidade)
                            <option value="{{ $especialidade->id }}"
                                {{ old('especialidade_id') == $especialidade->id ? 'selected' : '' }}>
                                {{ $especialidade->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('especialidade_id')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="expires_hours" class="form-label-with-icon">
                        <i class="fas fa-clock"></i>
                        Validade do Link
                    </label>
                    <select
                        id="expires_hours"
                        name="expires_hours"
                        class="form-input @error('expires_hours') error @enderror">
                        <option value="24" {{ old('expires_hours', '168') == '24' ? 'selected' : '' }}>24 horas</option>
                        <option value="72" {{ old('expires_hours', '168') == '72' ? 'selected' : '' }}>3 dias</option>
                        <option value="168" {{ old('expires_hours', '168') == '168' ? 'selected' : '' }}>7 dias (padrão)</option>
                        <option value="336" {{ old('expires_hours', '168') == '336' ? 'selected' : '' }}>14 dias</option>
                        <option value="720" {{ old('expires_hours', '168') == '720' ? 'selected' : '' }}>30 dias</option>
                    </select>
                    @error('expires_hours')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-link"></i>
                        Gerar Link de Convite
                    </button>
                    <a href="{{ route('admin.profissionais.index') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Lista de convites pendentes -->
    @if($pendingInvites->count() > 0)
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title">Convites Pendentes para Profissionais</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>E-mail</th>
                            <th>Nome</th>
                            <th>Especialidade</th>
                            <th>Criado em</th>
                            <th>Expira em</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingInvites as $invite)
                        <tr>
                            <td>{{ $invite->email }}</td>
                            <td>{{ $invite->user_data['name'] ?? '-' }}</td>
                            <td>
                                @if(isset($invite->user_data['especialidade_id']))
                                    @php
                                        $especialidade = $especialidades->find($invite->user_data['especialidade_id']);
                                    @endphp
                                    {{ $especialidade ? $especialidade->nome : '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $invite->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $invite->expires_at->isPast() ? 'badge-danger' : 'badge-success' }}">
                                    {{ $invite->expires_at->format('d/m/Y H:i') }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn btn-sm btn-info" onclick="copyInviteLink('{{ route('invite.register', $invite->token) }}')">
                                        <i class="fas fa-copy"></i> Copiar Link
                                    </button>
                                    <form method="POST" action="{{ route('invite.cancel', $invite->token) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Tem certeza que deseja cancelar este convite?')">
                                            <i class="fas fa-times"></i> Cancelar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function copyInviteLink(url) {
    navigator.clipboard.writeText(url).then(function() {
        // Criar notificação de sucesso
        const notification = document.createElement('div');
        notification.className = 'alert alert-success';
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        notification.innerHTML = '<i class="fas fa-check"></i> Link copiado para a área de transferência!';
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }).catch(function(err) {
        alert('Erro ao copiar link: ' + err);
    });
}
</script>
@endsection