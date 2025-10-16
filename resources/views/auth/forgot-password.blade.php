@extends('layouts.app')

@section('content')
<div class="register-background">
    <div class="auth-form-container">
        <div class="card">
            <div class="card-header text-center">
                <h4><i class="fas fa-key me-2"></i>Recuperar Senha</h4>
                <p class="text-muted mb-0">Digite seu e-mail para receber o link de recuperação</p>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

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

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>
                            Enviar Link de Recuperação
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
