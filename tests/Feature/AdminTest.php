<?php

namespace Tests\Feature;

use App\Models\MensagemContato;
use App\Models\Orcamento;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_convidado_e_redirecionado_para_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/produtos')->assertRedirect('/admin/login');
        $this->get('/admin/orcamentos')->assertRedirect('/admin/login');
    }

    public function test_pagina_de_login_responde_para_convidado(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_usuario_logado_acessa_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_login_com_credenciais_validas(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@costurart.com',
            'password' => bcrypt('password'),
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@costurart.com',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_exportar_orcamentos_retorna_csv(): void
    {
        $user = User::factory()->create();

        Orcamento::create([
            'nome' => 'Maria Silva',
            'whatsapp' => '(47) 99999-9999',
            'status' => 'novo',
        ]);

        $response = $this->actingAs($user)->get('/admin/orcamentos/exportar');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertHeader('content-disposition');
        $this->assertStringContainsString('Maria Silva', $response->streamedContent());
    }

    public function test_marcar_mensagem_como_lida(): void
    {
        $user = User::factory()->create();
        $mensagem = MensagemContato::create([
            'nome' => 'Maria',
            'whatsapp' => '(47) 99999-9999',
            'mensagem' => 'Olá, gostaria de um orçamento.',
        ]);

        $this->actingAs($user)
            ->patch("/admin/mensagens/{$mensagem->id}/lida")
            ->assertRedirect();

        $this->assertNotNull($mensagem->fresh()->lida_em);
    }

    public function test_login_com_credenciais_invalidas_falha(): void
    {
        User::factory()->create([
            'email' => 'admin@costurart.com',
            'password' => bcrypt('password'),
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@costurart.com',
            'password' => 'errada',
        ])->assertSessionHasErrors();

        $this->assertGuest();
    }
}
