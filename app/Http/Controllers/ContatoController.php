<?php

namespace App\Http\Controllers;

use App\Models\MensagemContato;
use App\Models\Orcamento;
use App\Notifications\NovaMensagemNotification;
use App\Notifications\NovoOrcamentoNotification;
use App\Services\Catalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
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
            'turnstileSiteKey' => config('services.turnstile.site_key'),
        ]);
    }

    public function mensagem(Request $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return back();
        }

        if (! $this->verificarTurnstile($request)) {
            return back()->withErrors(['turnstile' => 'Não foi possível confirmar que você não é um robô. Tente novamente.']);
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

        if (! $this->verificarTurnstile($request)) {
            return back()->withErrors(['turnstile' => 'Não foi possível confirmar que você não é um robô. Tente novamente.']);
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

    private function verificarTurnstile(Request $request): bool
    {
        $secret = config('services.turnstile.secret_key');

        if (! $secret) {
            return true;
        }

        $token = $request->input('cf-turnstile-response');

        if (! $token) {
            return false;
        }

        try {
            $resposta = Http::asForm()->timeout(5)->post(
                'https://challenges.cloudflare.com/turnstile/v0/siteverify',
                [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]
            );

            return (bool) $resposta->json('success');
        } catch (\Throwable $e) {
            Log::warning('Falha ao verificar Turnstile', ['erro' => $e->getMessage()]);

            return true;
        }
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
