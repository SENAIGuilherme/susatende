@extends('layouts.app')

@section('title', 'Cadastrar profissional - Administrador')

@section('content')
<div class="form-container fade-in">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Cadastrar Novo profissional</h2>
            <a href="{{ route('admin.painel') }}" class="btn btn-secondary btn-sm">
                ← Voltar
            </a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.profissionais.store') }}">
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
                            placeholder="Digite o nome completo do profissional">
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
                            placeholder="Digite o e-mail do profissional">
                        @error('email')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="cpf" class="form-label">CPF *</label>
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
                        <label for="phone" class="form-label">Telefone</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            class="form-input @error('phone') error @enderror"
                            value="{{ old('phone') }}"
                            required
                            maxlength="15"
                            pattern="\([0-9]{2}\) [0-9]{4,5}-[0-9]{4}"
                            placeholder="(00) 00000-0000">
                        @error('phone')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="birth_date" class="form-label">Data de Nascimento</label>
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

                </div>

                <div class="form-group">
                    <label for="especialidade_id" class="form-label">Especialidade Cadastrada</label>
                    <select
                        id="especialidade_id"
                        name="especialidade_id"
                        class="form-input @error('especialidade_id') error @enderror">
                        <option value="">Selecione uma especialidade (opcional)</option>
                        @foreach($especialidades as $especialidade)
                        <option value="{{ $especialidade->id }}" {{ old('especialidade_id') == $especialidade->id ? 'selected' : '' }}>
                            {{ $especialidade->nome }}
                        </option>
                        @endforeach
                    </select>
                    @error('especialidade_id')
                    <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="form-divider">
                <h3 class="form-subtitle">Senha de Acesso</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password" class="form-label">Senha Temporária *</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input @error('password') error @enderror"
                            required
                            minlength="8"
                            placeholder="Digite uma senha temporária (mín. 8 caracteres)">
                        @error('password')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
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
                        @error('password_confirmation')
                        <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

        <div class="alert alert-info">
            <strong>Informação:</strong> O profissional receberá as credenciais por e-mail e deverá alterar a senha no primeiro acesso.
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Cadastrar profissional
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
