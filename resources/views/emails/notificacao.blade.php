@component('mail::message')
# {{ $titulo }}

Olá, **{{ $user->name }}**!

{{ $mensagem }}

@if($url)
@component('mail::button', ['url' => $url, 'color' => $corBotao ?? 'primary'])
Ver Detalhes
@endcomponent
@endif

@if($tipo === 'consulta_agendada')
@component('mail::panel')
✅ **Consulta Agendada com Sucesso**

Sua consulta foi agendada e confirmada. Lembre-se de comparecer no horário marcado.
@endcomponent
@elseif($tipo === 'consulta_cancelada')
@component('mail::panel')
❌ **Consulta Cancelada**

Sua consulta foi cancelada. Se necessário, você pode agendar uma nova consulta através do sistema.
@endcomponent
@elseif($tipo === 'lembrete')
@component('mail::panel')
🔔 **Lembrete Importante**

Este é um lembrete sobre sua consulta ou compromisso agendado.
@endcomponent
@endif

---

Obrigado por usar o **SusAtende**!

Atenciosamente,<br>
{{ config('app.name') }}

@component('mail::subcopy')
Se você está tendo problemas para clicar no botão "Ver Detalhes", copie e cole a URL abaixo no seu navegador:
@if($url)
[{{ $url }}]({{ $url }})
@endif
@endcomponent
@endcomponent
