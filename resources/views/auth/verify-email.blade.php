@extends('layouts.app')

@section('title', 'Verificação de E-mail')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <h2 class="auth-title">
                Verifique seu e-mail
            </h2>
            <p class="auth-subtitle">
                Para continuar, você precisa confirmar seu endereço de e-mail
            </p>
        </div>

        <!-- Mensagens de status -->
        @if (session('status'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('status') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                {{ session('warning') }}
            </div>
        @endif

        <!-- Erros de validação -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-times-circle"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="auth-content">
            <div class="verification-info">
                <div class="verification-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                
                <h3 class="verification-title">
                    Confirme seu endereço de e-mail
                </h3>
                
                <p class="verification-description">
                    Enviamos um link de verificação para seu e-mail. Clique no link para ativar sua conta e começar a usar nossa plataforma.
                </p>

                <div class="info-box info-box-primary">
                    <h4><i class="fas fa-clipboard-list"></i> Instruções:</h4>
                    <ol>
                        <li>1. Verifique sua caixa de entrada</li>
                        <li>2. Procure por um e-mail de {{ config('app.name') }}</li>
                        <li>3. Clique no botão "Confirmar E-mail"</li>
                        <li>4. Retorne aqui para fazer login</li>
                    </ol>
                </div>

                <div class="info-box info-box-warning">
                    <p>
                        <strong><i class="fas fa-exclamation-triangle"></i> Não encontrou o e-mail?</strong><br>
                        Verifique sua pasta de spam ou lixo eletrônico. O e-mail pode ter sido filtrado automaticamente.
                    </p>
                </div>
            </div>

            <!-- Formulário para reenviar e-mail -->
            <form method="POST" action="{{ route('verification.send') }}" class="auth-form">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">
                        Digite seu e-mail para reenviar o link de verificação:
                    </label>
                    <input id="email" name="email" type="email" autocomplete="email" required 
                           class="form-input"
                           placeholder="seu@email.com" value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-envelope"></i>
                        Reenviar e-mail de verificação
                    </button>
                </div>
            </form>

            <div class="auth-links">
                <a href="{{ route('login') }}" class="auth-link">
                    <i class="fas fa-arrow-left"></i> Voltar para o login
                </a>
            </div>
        </div>

        <div class="auth-footer">
            <p>
                Problemas com a verificação? Entre em contato conosco.
            </p>
        </div>
    </div>
</div>
@endsection
