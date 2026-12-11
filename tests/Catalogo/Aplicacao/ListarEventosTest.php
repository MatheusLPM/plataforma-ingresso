<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Aplicacao;

use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;
use PHPUnit\Framework\TestCase;

class ListarEventosTest extends TestCase
{
    public function testListaOsEventos(): void
    {
        $listar = new ListarEventos(new EventosEmMemoria());

        $resultado = $listar->executar();

        $this->assertCount(3, $resultado->eventos);
        $this->assertSame('Festival de Jazz', $resultado->eventos[0]->nome);
    }
}
