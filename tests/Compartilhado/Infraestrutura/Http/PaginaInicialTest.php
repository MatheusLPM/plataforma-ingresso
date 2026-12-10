<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura\Http;

use Ingressos\Compartilhado\Infraestrutura\Http\PaginaInicial;
use Ingressos\Compartilhado\Infraestrutura\Request;
use PHPUnit\Framework\TestCase;

class PaginaInicialTest extends TestCase
{
    public function testRaizRespondePaginaInicial(): void
    {
        $resposta = (new PaginaInicial())->exibir(new Request('GET', '/'));

        $this->assertSame(200, $resposta->status);
        $this->assertSame('pagina inicial', $resposta->corpo);
    }
}
