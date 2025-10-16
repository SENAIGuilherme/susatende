@extends('layouts.app')

@section('title', 'Cadastrar Administrador - Administrador')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Cadastrar Novo Administrador</h2>
            <a href="{{ route('admin.painel') }}" class="btn btn-secondary btn-sm">
                ← Voltar
            </a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.admins.store') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="name" class="form-label">Nome Completo *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input @error('name') error @enderror"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Digite o nome completo do administrador">
                        @error('name')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">E-mail *</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input @error('email') error @enderror"
                            value="{{ old('email') }}"
                            required
                            placeholder="Digite o e-mail do administrador">
                        @error('email')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Senha *</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input @error('password') error @enderror"
                            required
                            minlength="8"
                            placeholder="Digite uma senha (mín. 8 caracteres)">
                        <div id="password-strength" class="password-strength"></div>
                        @error('password')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirmar Senha *</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-input @error('password_confirmation') error @enderror"
                        required
                        placeholder="Digite a senha novamente">
                    <div id="password-match" class="password-match"></div>
                    @error('password_confirmation')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-info">
                    <strong>Informação:</strong> Você está criando um novo administrador com acesso total ao sistema. O administrador receberá as credenciais por e-mail e deverá alterar a senha no primeiro acesso.
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Cadastrar Administrador
                    </button>
                    <a href="{{ route('admin.painel') }}" class="btn btn-secondary">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
