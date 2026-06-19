<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $ticket;
    protected $message;
    protected $replyAuthor;

    public function __construct(Ticket $ticket, TicketMessage $message, $replyAuthor)
    {
        $this->ticket = $ticket;
        $this->message = $message;
        $this->replyAuthor = $replyAuthor;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(" Nova resposta no ticket: {$this->ticket->ticket_number}")
            ->greeting("Olá!")
            ->line("**{$this->replyAuthor->name}** respondeu ao ticket **{$this->ticket->ticket_number}**")
            ->line("**Assunto:** {$this->ticket->subject}")
            ->line('**Resposta:**')
            ->line($this->message->content)
            ->action(' Ver Ticket', url('/tickets/' . $this->ticket->id))
            ->line('Este é um email automático. Por favor, não responda diretamente a este email.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'subject' => $this->ticket->subject,
            'reply_author' => $this->replyAuthor->name,
            'message' => $this->message->content,
            'type' => 'reply',
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->id,
            'ticket_number' => $this->ticket->ticket_number,
            'message' => "Nova resposta de {$this->replyAuthor->name}",
        ];
    }
}
