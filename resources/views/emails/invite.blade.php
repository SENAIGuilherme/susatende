<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convite - {{ config('app.name') }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 300;
        }
        .content {
            padding: 40px 30px;
        }
        .content h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }
        .content p {
            margin-bottom: 15px;
            font-size: 16px;
        }
        .invite-info {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 25px 0;
            border-radius: 5px;
        }
        .invite-info strong {
            color: #667eea;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            margin: 20px 0;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
            color: #666;
            border-top: 1px solid #e9ecef;
        }
        .warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .link-box {
            background-color: #f8f9fa;
            border: 2px dashed #667eea;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            word-break: break-all;
            font-family: monospace;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ config('app.name') }}</h1>
        </div>
        
        <div class="content">
            <h2>Você foi convidado(a)!</h2>
            
            <p>Olá{{ isset($userName) && $userName ? ', ' . $userName : '' }}!</p>
            
            <p>Você recebeu um convite para se cadastrar no <strong>{{ config('app.name') }}</strong> como <strong>{{ $userType === 'profissional' ? 'Profissional de Saúde' : 'Administrador' }}</strong>.</p>
            
            @if($userType === 'profissional')
                <div class="invite-info">
                    <strong>Tipo de Conta:</strong> Profissional de Saúde<br>
                    @if(isset($especialidade) && $especialidade)
                        <strong>Especialidade:</strong> {{ $especialidade }}<br>
                    @endif
                    <strong>E-mail:</strong> {{ $email }}
                </div>
            @else
                <div class="invite-info">
                    <strong>Tipo de Conta:</strong> Administrador<br>
                    <strong>E-mail:</strong> {{ $email }}
                </div>
                
                <div class="warning">
                    <strong>⚠️ Atenção:</strong> Esta conta terá acesso administrativo completo ao sistema. Use com responsabilidade.
                </div>
            @endif
            
            <p>Para completar seu cadastro, clique no botão abaixo:</p>
            
            <div style="text-align: center;">
                <a href="{{ $inviteLink }}" class="btn">Completar Cadastro</a>
            </div>
            
            <p>Ou copie e cole o link abaixo no seu navegador:</p>
            <div class="link-box">{{ $inviteLink }}</div>
            
            <div class="warning">
                <strong>Importante:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Este link é válido até <strong>{{ $expiresAt }}</strong></li>
                    <li>O link só pode ser usado uma única vez</li>
                    <li>Se você não solicitou este convite, pode ignorar este e-mail</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p>Este é um e-mail automático do sistema {{ config('app.name') }}.</p>
            <p>Se você tiver dúvidas, entre em contato conosco.</p>
        </div>
    </div>
</body>
</html>