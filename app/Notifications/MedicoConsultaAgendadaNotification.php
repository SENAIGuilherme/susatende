<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Consulta;
use App\Models\Notificacao;

class MedicoConsultaAgendadaNotification extends Notification
{
    use Queueable;

    public function __construct(public Consulta $consulta) {}

    public function via($notifiable): array
    {
        return ['custom']; // Usar sistema customizado em vez de database
    }

    /**
     * Criar notificação customizada
     */
    public function toCustom($notifiable): void
    {
        Notificacao::create([
            'user_id' => $notifiable->id,
            'titulo' => 'Nova consulta agendada',
            'mensagem' => 'Uma nova consulta foi agendada por ' . ($this->consulta->paciente->user->name ?? 'um paciente') . 
                         ' para ' . $this->consulta->data_consulta->format('d/m/Y') . 
                         ' às ' . $this->consulta->horario_inicio->format('H:i'),
            'tipo' => 'info',
            'url' => '/profissional/consultas/' . $this->consulta->id,
            'dados_extras' => [
                'consulta_id' => $this->consulta->id,
                'paciente_nome' => $this->consulta->paciente->user->name ?? '',
                'data_consulta' => $this->consulta->data_consulta->format('Y-m-d'),
                'horario_inicio' => $this->consulta->horario_inicio->format('H:i'),
                'especialidade' => $this->consulta->especialidade->nome ?? '',
            ]
        ]);
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Nova consulta agendada')
            ->line('Uma nova consulta foi agendada por um paciente.')
            ->line('Paciente: ' . ($this->consulta->paciente->user->name ?? ''))
            ->line('Especialidade: ' . ($this->consulta->especialidade->nome ?? ''))
            ->line('Data: ' . $this->consulta->data_consulta->format('d/m/Y'))
            ->line('Horário: ' . $this->consulta->horario_inicio->format('H:i'))
            ->action('Ver consulta', url('/profissional/consultas/' . $this->consulta->id));
    }
}
