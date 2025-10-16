@extends('layouts.app')

@section('title', 'Login - SusAtende')

@section('content')

    <div class="auth-form-container fade-in">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Entrar no Sistema</h2>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="form-label-with-icon">
                            <i class="fas fa-envelope"></i>
                            E-mail
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input @error('email') error @enderror"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="Digite seu e-mail">
                        @error('email')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label-with-icon">
                            <i class="fas fa-lock"></i>
                            Senha
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input @error('password') error @enderror"
                            required
                            placeholder="Digite sua senha">
                        @error('password')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Entrar
                        </button>
                    </div>

                    <div class="text-center">
                        <p class="mb-2">
                            <a href="{{ route('password.request') }}" class="link">
                                <i class="fas fa-key me-1"></i>
                                Esqueci minha senha
                            </a>
                        </p>
                        <p>Não tem uma conta?
                            <a href="{{ route('register') }}" class="link">Cadastre-se aqui</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
