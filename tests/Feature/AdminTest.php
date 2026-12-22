<?php

namespace Tests\Feature;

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
