@extends('layouts.app')

@section('title', $isAdmin ? 'Editar Administrador - SusAtende' : 'Editar Perfil - SusAtende')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ $isAdmin ? 'Editar Administrador' : 'Editar Perfil' }}</h2>
            @if($isAdmin)
            <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary btn-sm">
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

                @if($isAdmin)
                <hr class="my-4">
                <h4 class="mb-3">Alterar Senha</h4>
                <p class="text-muted mb-3">Deixe em branco se não quiser alterar a senha</p>
                @else
                <hr class="my-4">
                <h4 class="mb-3">Alterar Senha</h4>
                <p class="text-muted mb-3">Deixe em branco se não quiser alterar a senha</p>
                @endif

                <div class="form-group">
                    <label for="password" class="form-label">{{ $isAdmin ? 'Nova Senha' : 'Nova Senha' }}</label>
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

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        {{ $isAdmin ? 'Atualizar Administrador' : 'Atualizar Perfil' }}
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
