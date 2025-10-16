@extends('layouts.app')

@section('title', $isAdmin ? 'Editar Profissional - SusAtende' : 'Editar Perfil - SusAtende')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ $isAdmin ? 'Editar Profissional' : 'Editar Perfil' }}</h2>
            @if($isAdmin)
            <a href="{{ route('admin.profissionais.index') }}" class="btn btn-secondary btn-sm">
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

                @if($profissional)
                <div class="form-group">
                    <label for="especialidade_id" class="form-label">Especialidade{{ $isAdmin ? ' *' : '' }}</label>
                    <select name="especialidade_id" id="especialidade_id" class="form-input @error('especialidade_id') error @enderror" {{ $isAdmin ? 'required' : '' }}>
                        <option value="">Selecione uma especialidade</option>
                        @foreach($especialidades as $especialidade)
                        <option value="{{ $especialidade->id }}" 
                            {{ old('especialidade_id', $profissional->especialidade_id) == $especialidade->id ? 'selected' : '' }}>
                            {{ $especialidade->nome }}
                        </option>
                        @endforeach
                    </select>
                    @error('especialidade_id')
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
                        {{ $isAdmin ? 'Atualizar Profissional' : 'Atualizar Perfil' }}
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

