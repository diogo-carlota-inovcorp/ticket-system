<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $ticket;
    protected $operatorName;

    public function __construct(Ticket $ticket, $operatorName = null)
    {
        $this->ticket = $ticket;
        $this->operatorName = $operatorName;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // Podes adicionar 'broadcast', 'sms', etc
    }

    public function toMail($notifiable)
    {
        $message = (new MailMessage)
            ->subject(" Novo Ticket: {$this->ticket->ticket_number} - {$this->ticket->subject}")
            ->greeting($this->operatorName ? "Olá {$this->operatorName}!" : "Olá!")
            ->line('Um novo ticket foi criado e aguarda a sua atenção.')
            ->line('**Detalhes do Ticket:**')
            ->line("**Número:** {$this->ticket->ticket_number}")
            ->line("**Assunto:** {$this->ticket->subject}")
            ->line("**Inbox:** {$this->ticket->inbox->name}")
            ->line("**Entidade:** {$this->ticket->entity->name}")
            ->line("**Tipo:** {$this->ticket->type->name}")
            ->line("**Criado por:** {$this->ticket->createdBy->name}")
            ->line("**Estado:** {$this->ticket->status->name}");

        // Adicionar mensagem se existir
        if ($this->ticket->messages->first()) {
            $message->line('**Mensagem:**')
                    ->line($this->ticket->messages->first()->content);
        }

        return $message
            ->action(' Ver Ticket', url('/tickets/' . $this->ticket->id))
            ->line('Este é um email automático. Por favor, não responda diretamente a este email.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'subject' => $this->ticket->subject,
            'inbox' => $this->ticket->inbox->name,
            'entity' => $this->ticket->entity->name,
            'status' => $this->ticket->status->name,
            'created_by' => $this->ticket->createdBy->name,
            'message' => $this->ticket->messages->first()->content ?? null,
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'subject' => $this->ticket->subject,
            'message' => 'Novo ticket criado: ' . $this->ticket->subject,
        ];
    }
}
