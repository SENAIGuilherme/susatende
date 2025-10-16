@extends('layouts.app')

@section('title', $isAdmin ? 'Editar Paciente - SusAtende' : 'Editar Perfil - SusAtende')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ $isAdmin ? 'Editar Paciente' : 'Editar Perfil' }}</h2>
            @if($isAdmin)
            <a href="{{ route('admin.pacientes.index') }}" class="btn btn-secondary btn-sm">
                ← Voltar à Lista
            </a>
            @endif
        </div>
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ $formAction }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Nome Completo{{ $isAdmin ? ' *' : '' }}</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input @error('name') error @enderror"
                        value="{{ old('name', $user->name) }}"
                        required
                        placeholder="{{ $isAdmin ? 'Digite o nome completo' : 'Digite seu nome completo' }}">
                    @error('name')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">E-mail{{ $isAdmin ? ' *' : '' }}</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input @error('email') error @enderror"
                        value="{{ old('email', $user->email) }}"
                        required
                        placeholder="{{ $isAdmin ? 'Digite o e-mail' : 'Digite seu e-mail' }}">
                    @error('email')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cpf" class="form-label">CPF{{ $isAdmin ? ' *' : '' }}</label>
                    <input
                        type="text"
                        id="cpf"
                        name="cpf"
                        class="form-input @error('cpf') error @enderror"
                        value="{{ old('cpf', $user->cpf) }}"
                        required
                        placeholder="000.000.000-00"
                        maxlength="14">
                    @error('cpf')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Telefone{{ $isAdmin ? ' *' : '' }}</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        class="form-input @error('phone') error @enderror"
                        value="{{ old('phone', $user->phone) }}"
                        required
                        placeholder="(00) 00000-0000"
                        maxlength="15">
                    @error('phone')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="birth_date" class="form-label">Data de Nascimento{{ $isAdmin ? ' *' : '' }}</label>
                    <input
                        type="date"
                        id="birth_date"
                        name="birth_date"
                        class="form-input @error('birth_date') error @enderror"
                        value="{{ old('birth_date', $user->birth_date ? $user->birth_date->format('Y-m-d') : '') }}"
                        required>
                    @error('birth_date')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                @if($paciente)
                <div class="form-group">
                    <label for="cns" class="form-label">CNS (Cartão Nacional de Saúde)</label>
                    <input
                        type="text"
                        id="cns"
                        name="cns"
                        class="form-input @error('cns') error @enderror"
                        value="{{ old('cns', $paciente->cns) }}"
                        placeholder="000 0000 0000 0000"
                        maxlength="18"
                        pattern="[0-9]{3}\s[0-9]{4}\s[0-9]{4}\s[0-9]{4}"
                        title="Digite o CNS no formato: 000 0000 0000 0000">
                    @error('cns')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cep" class="form-label">CEP</label>
                    <input
                        type="text"
                        id="cep"
                        name="cep"
                        class="form-input @error('cep') error @enderror"
                        value="{{ old('cep', $paciente->cep) }}"
                        placeholder="00000-000"
                        maxlength="9"
                        pattern="[0-9]{5}-[0-9]{3}"
                        title="Digite o CEP no formato: 00000-000">
                    @error('cep')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                @endif

                @if(!$isAdmin)
                <hr class="my-4">
                <h4 class="mb-3">Alterar Senha</h4>
                <p class="text-muted mb-3">Deixe em branco se não quiser alterar a senha</p>

                <div class="form-group">
                    <label for="password" class="form-label">Nova Senha</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input @error('password') error @enderror"
                        placeholder="Digite a nova senha (mínimo 8 caracteres)">
                    @error('password')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirmar Nova Senha</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-input"
                        placeholder="Confirme a nova senha">
                </div>
                @endif

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        {{ $isAdmin ? 'Atualizar Paciente' : 'Atualizar Perfil' }}
                    </button>
                    <a href="{{ $cancelUrl }}" class="btn btn-secondary">
                        {{ $isAdmin ? 'Cancelar' : 'Voltar' }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
