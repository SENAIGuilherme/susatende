@extends('layouts.app')

@section('content')
<div class="register-background">
    <div class="auth-form-container">
        <div class="card">
            <div class="card-header text-center">
                <h4><i class="fas fa-lock me-2"></i>Redefinir Senha</h4>
                <p class="text-muted mb-0">Digite sua nova senha</p>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label-with-icon">
                            <i class="fas fa-envelope"></i>
                            E-mail
                        </label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus 
                               placeholder="Digite seu e-mail">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label-with-icon">
                            <i class="fas fa-lock"></i>
                            Nova Senha
                        </label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password" required autocomplete="new-password" 
                               placeholder="Digite sua nova senha">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password-confirm" class="form-label-with-icon">
                            <i class="fas fa-lock"></i>
                            Confirmar Nova Senha
                        </label>
                        <input id="password-confirm" type="password" class="form-control" 
                               name="password_confirmation" required autocomplete="new-password" 
                               placeholder="Confirme sua nova senha">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>
                            Redefinir Senha
                        </button>
                    </div>
                </form>

                <div class="text-center mt-3">
                    <p class="mb-0">
                        <a href="{{ route('login') }}" class="text-decoration-none">
                            <i class="fas fa-arrow-left me-1"></i>
                            Voltar ao Login
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
