<?php

namespace Tests\Feature;

use App\Models\MensagemContato;
use App\Models\Orcamento;
use App\Notifications\NovaMensagemNotification;
use App\Notifications\NovoOrcamentoNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LeadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contato_salva_mensagem_no_banco(): void
    {
        $this->from('/contato')
            ->post('/contato', [
                'nome' => 'Maria Silva',
                'whatsapp' => '(47) 99999-9999',
                'email' => 'maria@email.com',
                'mensagem' => 'Quero um orçamento de cortina.',
            ])
            ->assertRedirect('/contato');

        $this->assertDatabaseHas('mensagens_contato', [
            'nome' => 'Maria Silva',
            'whatsapp' => '(47) 99999-9999',
            'email' => 'maria@email.com',
        ]);
    }

    public function test_contato_notifica_por_email(): void
    {
        Notification::fake();

        $this->from('/contato')
            ->post('/contato', [
                'nome' => 'Maria Silva',
                'whatsapp' => '(47) 99999-9999',
                'mensagem' => 'Quero um orçamento.',
            ])
            ->assertRedirect('/contato');

        Notification::assertSentOnDemand(NovaMensagemNotification::class);
    }

    public function test_contato_nao_notifica_quando_honeypot_preenchido(): void
    {
        Notification::fake();

        $this->from('/contato')
            ->post('/contato', [
                'nome' => 'Bot',
                'whatsapp' => '000',
                'mensagem' => 'spam',
                'website' => 'http://spam.com',
            ])
            ->assertRedirect('/contato');

        Notification::assertNothingSent();
    }

    public function test_orcamento_notifica_por_email(): void
    {
        Notification::fake();

        $this->from('/contato')
            ->post('/orcamento', [
                'nome' => 'João Souza',
                'whatsapp' => '(47) 98888-8888',
                'itens' => [['tipo' => 'Cortina', 'quantidade' => 1]],
            ])
            ->assertRedirect('/contato');

        Notification::assertSentOnDemand(NovoOrcamentoNotification::class);
    }

    public function test_contato_exige_campos_obrigatorios(): void
    {
        $this->from('/contato')
            ->post('/contato', [])
            ->assertSessionHasErrors(['nome', 'whatsapp', 'mensagem']);

        $this->assertDatabaseCount('mensagens_contato', 0);
    }

    public function test_contato_ignora_honeypot(): void
    {
        $this->from('/contato')
            ->post('/contato', [
                'nome' => 'Bot',
                'whatsapp' => '000',
                'mensagem' => 'spam',
                'website' => 'http://spam.com',
            ])
            ->assertRedirect('/contato');

        $this->assertDatabaseCount('mensagens_contato', 0);
    }

    public function test_orcamento_salva_orcamento_e_itens(): void
    {
        $this->from('/contato')
            ->post('/orcamento', [
                'nome' => 'João Souza',
                'whatsapp' => '(47) 98888-8888',
                'email' => null,
                'instalacao' => 'Teto',
                'prazo' => 'Até 2 semanas',
                'endereco' => '89000-000',
                'observacoes' => 'Janela da sala',
                'itens' => [
                    [
                        'tipo' => 'Cortina',
                        'altura' => 200,
                        'largura' => 150,
                        'ambiente' => 'Sala',
                        'modelo' => 'Wave',
                        'tecido' => 'Linho',
                        'cor' => 'Bege',
                        'quantidade' => 2,
                    ],
                ],
            ])
            ->assertRedirect('/contato');

        $this->assertDatabaseHas('orcamentos', [
            'nome' => 'João Souza',
            'status' => 'novo',
        ]);

        $orcamento = Orcamento::first();
        $this->assertNotNull($orcamento);
        $this->assertDatabaseHas('orcamento_itens', [
            'orcamento_id' => $orcamento->id,
            'tipo' => 'Cortina',
            'quantidade' => 2,
        ]);
    }

    public function test_orcamento_exige_ao_menos_um_item(): void
    {
        $this->from('/contato')
            ->post('/orcamento', [
                'nome' => 'João',
                'whatsapp' => '(47) 98888-8888',
                'itens' => [],
            ])
            ->assertSessionHasErrors(['itens']);

        $this->assertDatabaseCount('orcamentos', 0);
    }

    public function test_orcamento_ignora_honeypot(): void
    {
        $this->from('/contato')
            ->post('/orcamento', [
                'nome' => 'Bot',
                'whatsapp' => '000',
                'itens' => [['tipo' => 'Cortina']],
                'website' => 'preenchido',
            ])
            ->assertRedirect('/contato');

        $this->assertDatabaseCount('orcamentos', 0);
    }

    public function test_contato_rejeita_quando_turnstile_falha(): void
    {
        config()->set('services.turnstile.secret_key', 'segredo-teste');
        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => false]),
        ]);

        $this->from('/contato')
            ->post('/contato', [
                'nome' => 'Bot',
                'whatsapp' => '000',
                'mensagem' => 'spam',
                'cf-turnstile-response' => 'token-invalido',
            ])
            ->assertSessionHasErrors('turnstile');

        $this->assertDatabaseCount('mensagens_contato', 0);
    }

    public function test_contato_exige_token_turnstile_quando_configurado(): void
    {
        config()->set('services.turnstile.secret_key', 'segredo-teste');

        $this->from('/contato')
            ->post('/contato', [
                'nome' => 'Sem token',
                'whatsapp' => '(47) 99999-9999',
                'mensagem' => 'Olá',
            ])
            ->assertSessionHasErrors('turnstile');

        $this->assertDatabaseCount('mensagens_contato', 0);
    }

    public function test_contato_aceita_quando_turnstile_aprova(): void
    {
        config()->set('services.turnstile.secret_key', 'segredo-teste');
        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => true]),
        ]);

        $this->from('/contato')
            ->post('/contato', [
                'nome' => 'Maria',
                'whatsapp' => '(47) 99999-9999',
                'mensagem' => 'Olá',
                'cf-turnstile-response' => 'token-valido',
            ])
            ->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('mensagens_contato', ['nome' => 'Maria']);
    }

    public function test_endpoint_tem_rate_limit(): void
    {
        $payload = [
            'nome' => 'Teste',
            'whatsapp' => '(47) 90000-0000',
            'mensagem' => 'Teste',
        ];

        foreach (range(1, 5) as $i) {
            $this->from('/contato')->post('/contato', $payload);
        }

        $this->from('/contato')->post('/contato', $payload)->assertStatus(429);

        $this->assertSame(5, MensagemContato::count());
    }
}
