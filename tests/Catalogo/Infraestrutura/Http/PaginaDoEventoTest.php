<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http;

use DateTimeImmutable;
use Ingressos\Catalogo\Aplicacao\EventoDetalhado;
use Ingressos\Catalogo\Aplicacao\SessaoDetalhada;
use Ingressos\Catalogo\Dominio\Local;
use Ingressos\Catalogo\Dominio\StatusDaSessao;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDoEvento;
use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Testes\Catalogo\Infraestrutura\Http\Dubles\MostrarEventoComRespostaPronta;
use PHPUnit\Framework\TestCase;

class PaginaDoEventoTest extends TestCase
{
    public function testEventoExistenteMostraLocalESessoes(): void
    {
        $sessao = new SessaoDetalhada(3, new DateTimeImmutable('2027-03-12 20:00'), StatusDaSessao::AVenda, []);
        $evento = new EventoDetalhado(1, 'Festival de Jazz', new Local('Teatro Municipal', 'Goiânia', 1200), [$sessao]);
        $pagina = new PaginaDoEvento(new MostrarEventoComRespostaPronta($evento));

        $resposta = $pagina->exibir($this->requestComId('1'));

        $this->assertSame(200, $resposta->status);
        $this->assertStringContainsString('Festival de Jazz', $resposta->corpo);
        $this->assertStringContainsString('Teatro Municipal, Goiânia', $resposta->corpo);
        $this->assertStringContainsString('<a href="/sessoes/3">12/03/2027 20:00</a> (À venda)', $resposta->corpo);
    }

    public function testNomeDoEventoSaiEscapado(): void
    {
        $evento = new EventoDetalhado(1, 'Rock & <b>Pop</b>', new Local('Arena', 'Brasília', 100), []);
        $pagina = new PaginaDoEvento(new MostrarEventoComRespostaPronta($evento));

        $resposta = $pagina->exibir($this->requestComId('1'));

        $this->assertStringContainsString('Rock &amp; &lt;b&gt;Pop&lt;/b&gt;', $resposta->corpo);
    }

    public function testEventoInexistenteResponde404(): void
    {
        $pagina = new PaginaDoEvento(new MostrarEventoComRespostaPronta(null));

        $resposta = $pagina->exibir($this->requestComId('999'));

        $this->assertSame(404, $resposta->status);
    }

    private function requestComId(string $id): Request
    {
        return (new Request('GET', "/eventos/{$id}"))->comParametrosDaRota(['id' => $id]);
    }
}
