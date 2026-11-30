<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    public function testHomePageRendersWithSidebar(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('pages.home.index');
        $response->assertSee('id="appSidebar"', false);
        $response->assertSeeInOrder(['Início', 'Produtos', 'Categorias', 'Carrinhos', 'Pedidos', 'Usuários']);
    }
}
