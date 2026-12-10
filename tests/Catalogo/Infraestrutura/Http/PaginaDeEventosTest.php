<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\EventoDetalhado;
use Ingressos\Catalogo\Dominio\Local;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDeEventos;
use Ingressos\Testes\Catalogo\Infraestrutura\Http\Dubles\ListarEventosComRespostaPronta;
use PHPUnit\Framework\TestCase;

class PaginaDeEventosTest extends TestCase
{
    public function testListaOsEventosComLinkParaODetalhe(): void
    {
        $evento = new EventoDetalhado(7, 'Festival de Jazz', new Local('Teatro', 'Goiânia', 100), []);
        $pagina = new PaginaDeEventos(new ListarEventosComRespostaPronta([$evento]));

        $resposta = $pagina->exibir();

        $this->assertSame(200, $resposta->status);
        $this->assertSame('text/html; charset=utf-8', $resposta->cabecalhos['Content-Type']);
        $this->assertStringContainsString('<a href="/eventos/7">Festival de Jazz</a>', $resposta->corpo);
    }

    public function testNomeDoEventoSaiEscapado(): void
    {
        $evento = new EventoDetalhado(1, '<script>alert(1)</script>', new Local('Teatro', 'Goiânia', 100), []);
        $pagina = new PaginaDeEventos(new ListarEventosComRespostaPronta([$evento]));

        $resposta = $pagina->exibir();

        $this->assertStringNotContainsString('<script>', $resposta->corpo);
        $this->assertStringContainsString('&lt;script&gt;', $resposta->corpo);
    }

    public function testSemEventosAvisaQueNaoHaEventos(): void
    {
        $pagina = new PaginaDeEventos(new ListarEventosComRespostaPronta([]));

        $resposta = $pagina->exibir();

        $this->assertSame(200, $resposta->status);
        $this->assertStringContainsString('Nenhum evento', $resposta->corpo);
    }
}
