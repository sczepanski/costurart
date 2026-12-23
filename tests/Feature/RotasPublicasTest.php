<?php

namespace Tests\Feature;

use Database\Seeders\CatalogoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RotasPublicasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogoSeeder::class);
    }

    public function test_home_responde_com_sucesso(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_catalogo_responde_com_sucesso(): void
    {
        $this->get('/produtos')->assertOk();
    }

    public function test_galeria_responde_com_sucesso(): void
    {
        $this->get('/galeria')->assertOk();
    }

    public function test_contato_responde_com_sucesso(): void
    {
        $this->get('/contato')->assertOk();
    }

    public function test_rota_inexistente_retorna_404(): void
    {
        $this->get('/esta-rota-nao-existe')->assertNotFound();
    }

    public function test_politica_de_privacidade_responde_com_sucesso(): void
    {
        $this->get('/politica-de-privacidade')->assertOk();
    }

    public function test_robots_txt_responde_com_sucesso(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('content-type', 'text/plain; charset=UTF-8');
    }

    public function test_sitemap_xml_responde_com_sucesso(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();

        $response->assertHeader('content-type', 'application/xml; charset=UTF-8');
        $response->assertSee('<loc>', false);
    }
}
