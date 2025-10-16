<!DOCTYPE html>
<html lang="pt-BR" class="email-password-reset">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperação de Senha - SUS Atende</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏥 SUS Atende</div>
            <h2>Recuperação de Senha</h2>
        </div>
        
        <p>Olá,</p>
        
        <p>Você solicitou a recuperação de senha para sua conta no <strong>SUS Atende</strong>.</p>
        
        <p>Para redefinir sua senha, clique no botão abaixo:</p>
        
        <div class="text-center">
            <a href="{{ url('reset-password/' . $token) }}" class="btn">
                🔑 Redefinir Senha
            </a>
        </div>
        
        <p>Ou copie e cole o seguinte link no seu navegador:</p>
        <p class="link-display">
            {{ url('reset-password/' . $token) }}
        </p>
        
        <div class="warning">
            <strong>⚠️ Importante:</strong>
            <ul>
                <li>Este link é válido por apenas <strong>60 minutos</strong></li>
                <li>Se você não solicitou esta recuperação, ignore este e-mail</li>
                <li>Nunca compartilhe este link com outras pessoas</li>
            </ul>
        </div>
        
        <p>Se você tiver alguma dúvida ou problema, entre em contato conosco.</p>
        
        <p>Atenciosamente,<br>
        <strong>Equipe SUS Atende</strong></p>
        
        <div class="footer">
            <p>Este é um e-mail automático, não responda a esta mensagem.</p>
            <p>© {{ date('Y') }} SUS Atende - Sistema Unificado de Saúde</p>
        </div>
    </div>
</body>
</html>
