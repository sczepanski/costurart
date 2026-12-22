<?php

namespace App\Http\Controllers;

use App\Models\MensagemContato;
use App\Models\Orcamento;
use App\Notifications\NovaMensagemNotification;
use App\Notifications\NovoOrcamentoNotification;
use App\Services\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class ContatoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Contato', [
            'opcoes' => Catalogo::opcoesFormulario(),
        ]);
    }

    public function mensagem(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return back();
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'mensagem' => ['required', 'string', 'max:5000'],
        ]);

        $mensagem = MensagemContato::create($dados);

        $this->notificarLead(new NovaMensagemNotification($mensagem));

        return back();
    }

    public function orcamento(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return back();
        }

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'instalacao' => ['nullable', 'string', 'max:100'],
            'prazo' => ['nullable', 'string', 'max:100'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
            'itens' => ['required', 'array', 'min:1', 'max:20'],
            'itens.*.tipo' => ['nullable', 'string', 'max:50'],
            'itens.*.altura' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'itens.*.largura' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'itens.*.ambiente' => ['nullable', 'string', 'max:100'],
            'itens.*.modelo' => ['nullable', 'string', 'max:100'],
            'itens.*.tecido' => ['nullable', 'string', 'max:100'],
            'itens.*.cor' => ['nullable', 'string', 'max:100'],
            'itens.*.quantidade' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $orcamento = Orcamento::create(collect($dados)->except('itens')->all());

        foreach ($dados['itens'] as $item) {
            $orcamento->itens()->create($item);
        }

        $this->notificarLead(new NovoOrcamentoNotification($orcamento->load('itens')));

        return back();
    }

    private function notificarLead($notification): void
    {
        try {
            Notification::route('mail', config('services.lead_notification_email'))
                ->notify($notification);
        } catch (\Throwable $e) {
            Log::warning('Falha ao notificar lead por e-mail', ['erro' => $e->getMessage()]);
        }
    }
}
