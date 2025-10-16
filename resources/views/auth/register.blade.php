@extends('layouts.app')

@section('title', 'Cadastro de Paciente - SusAtende')

@section('content')



    <div class="auth-form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Cadastro de Paciente</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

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
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Digite seu nome completo">
                    @error('name')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label-with-icon">
                        <i class="fas fa-envelope"></i>
                        E-mail *
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input @error('email') error @enderror"
                        value="{{ old('email') }}"
                        required
                        placeholder="Digite seu e-mail">
                    @error('email')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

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
                        value="{{ old('cpf') }}"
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
                        value="{{ old('phone') }}"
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
                        value="{{ old('birth_date') }}"
                        required>
                    @error('birth_date')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cns" class="form-label-with-icon">
                        <i class="fas fa-notes-medical"></i>
                        CNS - Cartão Nacional de Saúde
                    </label>
                    <input
                        type="text"
                        id="cns"
                        name="cns"
                        class="form-input @error('cns') error @enderror"
                        value="{{ old('cns') }}"
                        maxlength="18"
                        pattern="[0-9]{3}\s[0-9]{4}\s[0-9]{4}\s[0-9]{4}"
                        title="Digite o CNS no formato: 000 0000 0000 0000"
                        placeholder="000 0000 0000 0000">
                    @error('cns')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cep" class="form-label-with-icon">
                        <i class="fas fa-map-marker-alt"></i>
                        CEP
                    </label>
                    <input
                        type="text"
                        id="cep"
                        name="cep"
                        class="form-input @error('cep') error @enderror"
                        value="{{ old('cep') }}"
                        maxlength="9"
                        pattern="[0-9]{5}-[0-9]{3}"
                        title="Digite o CEP no formato: 00000-000"
                        placeholder="00000-000">
                    @error('cep')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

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
                        minlength="6"
                        placeholder="Digite uma senha (mín. 6 caracteres)">
                    <div id="password-strength" class="password-strength"></div>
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
                        class="form-input @error('password_confirmation') error @enderror"
                        required
                        placeholder="Digite a senha novamente">
                    <div id="password-match" class="password-match"></div>
                    @error('password_confirmation')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="form-check">
                        <input
                            type="checkbox"
                            id="aceitar_termos"
                            name="aceitar_termos"
                            class="form-check-input @error('aceitar_termos') error @enderror"
                            value="1"
                            {{ old('aceitar_termos') ? 'checked' : '' }}
                            required>
                        <label for="aceitar_termos" class="form-check-label">
                            Li e aceito os <a href="#" target="_blank" class="link">Termos de Uso</a> e a <a href="#" target="_blank" class="link">Política de Privacidade</a> *
                        </label>
                    </div>
                    @error('aceitar_termos')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">
                        Cadastrar
                    </button>
                </div>

                <div class="text-center">
                    <p>Já tem uma conta?
                        <a href="{{ route('login') }}" class="link">Faça login aqui</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
