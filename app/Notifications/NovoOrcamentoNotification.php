<?php

namespace App\Notifications;

use App\Models\Orcamento;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NovoOrcamentoNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Orcamento $orcamento) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $orcamento = $this->orcamento->loadMissing('itens');

        $mail = (new MailMessage)
            ->subject("Novo orçamento — {$orcamento->nome}")
            ->greeting('Novo orçamento recebido')
            ->line("**Cliente:** {$orcamento->nome}")
            ->line("**WhatsApp:** {$orcamento->whatsapp}");

        if ($orcamento->email) {
            $mail->line("**E-mail:** {$orcamento->email}");
        }

        $mail->line('**Itens:**')
            ->line("- {$orcamento->itens->count()} janela(s)/item(ns)");

        if ($orcamento->instalacao || $orcamento->prazo) {
            $mail->line('**Preferências:**')
                ->when($orcamento->instalacao, fn ($m) => $m->line("- Instalação: {$orcamento->instalacao}"))
                ->when($orcamento->prazo, fn ($m) => $m->line("- Prazo: {$orcamento->prazo}"));
        }

        if ($orcamento->endereco) {
            $mail->line("**Endereço:** {$orcamento->endereco}");
        }

        if ($orcamento->observacoes) {
            $mail->line("**Observações:** {$orcamento->observacoes}");
        }

        return $mail->action('Ver no admin', url("/admin/orcamentos/{$orcamento->id}"));
    }
}
