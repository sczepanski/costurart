<?php

namespace App\Notifications;

use App\Models\MensagemContato;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NovaMensagemNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly MensagemContato $mensagem) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mensagem = $this->mensagem;
        $preview = Str::limit($mensagem->mensagem, 300);

        $mail = (new MailMessage)
            ->subject("Nova mensagem de contato — {$mensagem->nome}")
            ->greeting('Nova mensagem de contato')
            ->line("**Nome:** {$mensagem->nome}")
            ->line("**WhatsApp:** {$mensagem->whatsapp}")
            ->line("**Mensagem:** {$preview}");

        if ($mensagem->email) {
            $mail->line("**E-mail:** {$mensagem->email}");
        }

        return $mail->action('Ver no admin', url('/admin/mensagens'));
    }
}
