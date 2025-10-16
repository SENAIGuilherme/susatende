<?php $__env->startComponent('mail::message'); ?>
# <?php echo new \Illuminate\Support\EncodedHtmlString($titulo); ?>


Olá, **<?php echo new \Illuminate\Support\EncodedHtmlString($user->name); ?>**!

<?php echo new \Illuminate\Support\EncodedHtmlString($mensagem); ?>


<?php if($url): ?>
<?php $__env->startComponent('mail::button', ['url' => $url, 'color' => $corBotao ?? 'primary']); ?>
Ver Detalhes
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>

<?php if($tipo === 'consulta_agendada'): ?>
<?php $__env->startComponent('mail::panel'); ?>
✅ **Consulta Agendada com Sucesso**

Sua consulta foi agendada e confirmada. Lembre-se de comparecer no horário marcado.
<?php echo $__env->renderComponent(); ?>
<?php elseif($tipo === 'consulta_cancelada'): ?>
<?php $__env->startComponent('mail::panel'); ?>
❌ **Consulta Cancelada**

Sua consulta foi cancelada. Se necessário, você pode agendar uma nova consulta através do sistema.
<?php echo $__env->renderComponent(); ?>
<?php elseif($tipo === 'lembrete'): ?>
<?php $__env->startComponent('mail::panel'); ?>
🔔 **Lembrete Importante**

Este é um lembrete sobre sua consulta ou compromisso agendado.
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>

---

Obrigado por usar o **SusAtende**!

Atenciosamente,<br>
<?php echo new \Illuminate\Support\EncodedHtmlString(config('app.name')); ?>


<?php $__env->startComponent('mail::subcopy'); ?>
Se você está tendo problemas para clicar no botão "Ver Detalhes", copie e cole a URL abaixo no seu navegador:
<?php if($url): ?>
[<?php echo new \Illuminate\Support\EncodedHtmlString($url); ?>](<?php echo new \Illuminate\Support\EncodedHtmlString($url); ?>)
<?php endif; ?>
<?php echo $__env->renderComponent(); ?>
<?php echo $__env->renderComponent(); ?>
<?php /**PATH C:\projetos\susatende\resources\views/emails/notificacao.blade.php ENDPATH**/ ?>