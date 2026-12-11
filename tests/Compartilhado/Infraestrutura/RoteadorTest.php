<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura;

use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Compartilhado\Infraestrutura\Roteador;
use PHPUnit\Framework\TestCase;

class RoteadorTest extends TestCase
{
    /** @return array{status: int, controller: string, action: string, request: Request, metodosPermitidos: list<string>} */
    private function resolver(string $metodo, string $uri): array
    {
        $roteador = new Roteador();
        $roteador->adicionarRota('/eventos', 'GET', \stdClass::class, 'listar');
        $roteador->adicionarRota('/eventos/{id}', 'GET', \stdClass::class, 'exibir');

        return $roteador->dispatch(new Request($metodo, $uri));
    }

    public function testRotaEstaticaResponde200(): void
    {
        $resultado = $this->resolver('GET', '/eventos');

        $this->assertSame(200, $resultado['status']);
        $this->assertSame('listar', $resultado['action']);
    }

    public function testRotaComParametroEntregaOParametroNoRequest(): void
    {
        $resultado = $this->resolver('GET', '/eventos/42');

        $this->assertSame(200, $resultado['status']);
        $this->assertSame('42', $resultado['request']->rotaParametro('id'));
    }

    public function testCaminhoQueNaoCasaResponde404(): void
    {
        $this->assertSame(404, $this->resolver('GET', '/eventos/abc')['status']);
        $this->assertSame(404, $this->resolver('GET', '/rota-que-nao-existe')['status']);
    }

    public function testMetodoErradoResponde405ComMetodosAceitos(): void
    {
        $resultado = $this->resolver('DELETE', '/eventos/1');

        $this->assertSame(405, $resultado['status']);
        $this->assertSame(['GET'], $resultado['metodosPermitidos']);
    }

    public function testQueryStringEBarraFinalNaoAtrapalham(): void
    {
        $resultado = $this->resolver('GET', '/eventos/42/?pagina=2');

        $this->assertSame(200, $resultado['status']);
        $this->assertSame('42', $resultado['request']->rotaParametro('id'));
    }
}
