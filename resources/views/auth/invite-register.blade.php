@extends('layouts.app')

@section('title', 'Cadastro via Convite - SusAtende')

@section('content')
    <div class="auth-form-container fade-in">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">
                    @if($invite->user_type === 'profissional')
                        Cadastro de Profissional
                    @else
                        Cadastro de Administrador
                    @endif
                </h2>
                <p class="text-muted">Complete seu cadastro usando o link de convite</p>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('invite.process', $invite->token) }}">
                    @csrf

                    <!-- Informações pré-preenchidas (somente leitura) -->
                    <div class="form-group">
                        <label for="email" class="form-label-with-icon">
                            <i class="fas fa-envelope"></i>
                            E-mail
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            value="{{ $invite->email }}"
                            readonly
                            style="background-color: #f8f9fa; cursor: not-allowed;">
                    </div>

                    <!-- Nome (editável se não foi pré-preenchido) -->
                    <div class="form-group">
                        <label for="name" class="form-label-with-icon">
                            <i class="fas fa-user"></i>
                            Nome Completo *
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input @error('name') error @enderror"
                            value="{{ old('name', $userData['name'] ?? '') }}"
                            required
                            autofocus
                            placeholder="Digite seu nome completo">
                        @error('name')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($invite->user_type === 'profissional')
                        <!-- Campos específicos para profissionais -->
                        <div class="form-group">
                            <label for="cpf" class="form-label-with-icon">
                                <i class="fas fa-id-card"></i>
                                CPF *
                            </label>
                            <input
                                type="text"
                                id="cpf"
                                name="cpf"
                                class="form-input @error('cpf') error @enderror"
                                value="{{ old('cpf', $userData['cpf'] ?? '') }}"
                                required
                                maxlength="14"
                                pattern="[0-9]{3}\.[0-9]{3}\.[0-9]{3}-[0-9]{2}"
                                title="Digite o CPF no formato: 000.000.000-00"
                                placeholder="000.000.000-00">
                            @error('cpf')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label-with-icon">
                                <i class="fas fa-phone"></i>
                                Telefone
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-input @error('phone') error @enderror"
                                value="{{ old('phone', $userData['phone'] ?? '') }}"
                                maxlength="15"
                                pattern="\([0-9]{2}\) [0-9]{4,5}-[0-9]{4}"
                                placeholder="(00) 00000-0000">
                            @error('phone')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="birth_date" class="form-label-with-icon">
                                <i class="fas fa-calendar-alt"></i>
                                Data de Nascimento
                            </label>
                            <input
                                type="date"
                                id="birth_date"
                                name="birth_date"
                                class="form-input @error('birth_date') error @enderror"
                                value="{{ old('birth_date', $userData['birth_date'] ?? '') }}">
                            @error('birth_date')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="especialidade_id" class="form-label-with-icon">
                                <i class="fas fa-stethoscope"></i>
                                Especialidade
                            </label>
                            <select
                                id="especialidade_id"
                                name="especialidade_id"
                                class="form-input @error('especialidade_id') error @enderror">
                                <option value="">Selecione uma especialidade</option>
                                @foreach($especialidades as $especialidade)
                                    <option value="{{ $especialidade->id }}"
                                        {{ old('especialidade_id', $userData['especialidade_id'] ?? '') == $especialidade->id ? 'selected' : '' }}>
                                        {{ $especialidade->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('especialidade_id')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <!-- Senha (sempre obrigatória) -->
                    <div class="form-group">
                        <label for="password" class="form-label-with-icon">
                            <i class="fas fa-lock"></i>
                            Senha *
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input @error('password') error @enderror"
                            required
                            minlength="8"
                            placeholder="Digite sua senha">
                        @error('password')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label-with-icon">
                            <i class="fas fa-lock"></i>
                            Confirmar Senha *
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-input"
                            required
                            minlength="8"
                            placeholder="Confirme sua senha">
                    </div>

                    <!-- Informações sobre o convite -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Informações do Convite:</strong><br>
                        Tipo de conta: {{ $invite->user_type === 'profissional' ? 'Profissional de Saúde' : 'Administrador' }}<br>
                        Válido até: {{ $invite->expires_at->format('d/m/Y H:i') }}
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-full">
                            <i class="fas fa-user-plus"></i>
                            Criar Conta
                        </button>
                    </div>
                </form>

                <div class="auth-links">
                    <p>Já possui uma conta? <a href="{{ route('login') }}">Faça login</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Máscara para CPF
        document.getElementById('cpf')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = value;
        });

        // Máscara para telefone
        document.getElementById('phone')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 10) {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{4})(\d)/, '$1-$2');
            } else {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
            }
            e.target.value = value;
        });
    </script>
@endsection