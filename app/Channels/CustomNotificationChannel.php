<?php
namespace App\Channels;

use Illuminate\Notifications\Notification;

class CustomNotificationChannel
{
    /**
     * Send the given notification.
     */
    public function send($notifiable, Notification $notification): void
    {
        if (method_exists($notification, 'toCustom')) {
            /** @var array $data */
            $data = call_user_func([$notification, 'toCustom'], $notifiable);
            
            // Aqui você pode implementar a lógica de envio
            // Por exemplo, salvar no banco de dados, enviar por websocket, etc.
            // Por agora, vamos apenas armazenar na tabela notificacoes
            \App\Models\Notificacao::create([
                'user_id' => $notifiable->id,
                'titulo' => $data['titulo'] ?? 'Notificação',
                'mensagem' => $data['mensagem'] ?? '',
                'tipo' => $data['tipo'] ?? 'info',
                'lida' => false,
            ]);
        }
    }
}
