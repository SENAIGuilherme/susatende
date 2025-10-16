<!DOCTYPE html>
<html lang="pt-BR" class="email-verification">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirme seu endereço de e-mail</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="icon">✉️</div>
            <div class="logo">{{ config('app.name') }}</div>
            <h1 class="title">Confirme seu endereço de e-mail</h1>
        </div>

        <div class="greeting">
            Olá, {{ $user->name }}!
        </div>

        <div class="content">
            <p>Obrigado por se registrar no <strong>{{ config('app.name') }}</strong>! Para completar seu cadastro e começar a usar nossa plataforma, você precisa confirmar seu endereço de e-mail.</p>
            
            <div class="instructions">
                <strong>📋 Instruções para confirmar seu e-mail:</strong>
                <ol>
                    <li>Clique no botão "Confirmar E-mail" abaixo</li>
                    <li>Você será redirecionado para nossa plataforma</li>
                    <li>Sua conta será ativada automaticamente</li>
                    <li>Faça login com suas credenciais</li>
                </ol>
            </div>
        </div>

        <div class="verification-button">
            <a href="{{ $verificationUrl }}" class="btn">✅ Confirmar E-mail</a>
        </div>

        <div class="alternative-link">
            <strong>Não consegue clicar no botão?</strong><br>
            Copie e cole este link no seu navegador:<br>
            <a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a>
        </div>

        <div class="warning">
            <strong>⚠️ Importante:</strong>
            <ul>
                <li>Este link é válido por <strong>24 horas</strong></li>
                <li>Após este período, você precisará solicitar um novo link</li>
                <li>Se você não se registrou em nossa plataforma, ignore este e-mail</li>
                <li>Nunca compartilhe este link com outras pessoas</li>
            </ul>
        </div>

        <div class="content">
            <p>Após confirmar seu e-mail, você terá acesso completo a todos os recursos da plataforma:</p>
            <ul>
                <li>🏥 Agendamento de consultas</li>
                <li>📋 Histórico médico</li>
                <li>💬 Comunicação com profissionais</li>
                <li>📊 Acompanhamento de tratamentos</li>
                <li>🔔 Notificações importantes</li>
            </ul>
        </div>

        <div class="footer">
            <p>Se você tiver alguma dúvida ou problema, entre em contato conosco.</p>
            <p>Atenciosamente,<br><strong>Equipe {{ config('app.name') }}</strong></p>
            <hr>
            <p class="small-text">
                Este é um e-mail automático, por favor não responda.<br>
                © {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.
            </p>
        </div>
    </div>
</body>
</html>
