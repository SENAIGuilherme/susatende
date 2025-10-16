<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NotificacaoSistemaEmail extends Notification
{
    use Queueable;

    protected $titulo;
    protected $mensagem;
    protected $tipo;
    protected $url;

    /**
     * Create a new notification instance.
     */
    public function __construct($titulo, $mensagem, $tipo = 'info', $url = null)
    {
        $this->titulo = $titulo;
        $this->mensagem = $mensagem;
        $this->tipo = $tipo;
        $this->url = $url;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        // Determinar cor do botão baseado no tipo
        $corBotao = 'primary';
        switch ($this->tipo) {
            case 'consulta_agendada':
                $corBotao = 'success';
                break;
            case 'consulta_cancelada':
                $corBotao = 'error';
                break;
            case 'lembrete':
                $corBotao = 'warning';
                break;
        }

        return (new MailMessage)
            ->subject($this->titulo)
            ->markdown('emails.notificacao', [
                'titulo' => $this->titulo,
                'mensagem' => $this->mensagem,
                'tipo' => $this->tipo,
                'url' => $this->url,
                'user' => $notifiable,
                'corBotao' => $corBotao
            ]);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable)
    {
        return [
            'titulo' => $this->titulo,
            'mensagem' => $this->mensagem,
            'tipo' => $this->tipo,
            'url' => $this->url,
        ];
    }
}
