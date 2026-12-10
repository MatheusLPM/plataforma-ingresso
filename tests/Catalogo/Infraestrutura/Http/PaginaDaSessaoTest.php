<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http;

use DateTimeImmutable;
use Ingressos\Catalogo\Aplicacao\SessaoDetalhada;
use Ingressos\Catalogo\Dominio\Setor;
use Ingressos\Catalogo\Dominio\StatusDaSessao;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDaSessao;
use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Testes\Catalogo\Infraestrutura\Http\Dubles\MostrarSessaoComRespostaPronta;
use PHPUnit\Framework\TestCase;

class PaginaDaSessaoTest extends TestCase
{
    public function testSessaoExistenteMostraSetoresComPreco(): void
    {
        $setores = [new Setor('Plateia', 12000), new Setor('Camarote', 150050)];
        $sessao = new SessaoDetalhada(1, new DateTimeImmutable('2027-03-12 20:00'), StatusDaSessao::Esgotada, $setores);
        $pagina = new PaginaDaSessao(new MostrarSessaoComRespostaPronta($sessao));

        $resposta = $pagina->exibir($this->requestComId('1'));

        $this->assertSame(200, $resposta->status);
        $this->assertStringContainsString('Esgotada', $resposta->corpo);
        $this->assertStringContainsString('<li>Plateia: R$ 120,00</li>', $resposta->corpo);
        $this->assertStringContainsString('<li>Camarote: R$ 1.500,50</li>', $resposta->corpo);
    }

    public function testNomeDoSetorSaiEscapado(): void
    {
        $setores = [new Setor('<i>VIP</i>', 1000)];
        $sessao = new SessaoDetalhada(1, new DateTimeImmutable('2027-03-12 20:00'), StatusDaSessao::AVenda, $setores);
        $pagina = new PaginaDaSessao(new MostrarSessaoComRespostaPronta($sessao));

        $resposta = $pagina->exibir($this->requestComId('1'));

        $this->assertStringContainsString('&lt;i&gt;VIP&lt;/i&gt;', $resposta->corpo);
    }

    public function testSessaoInexistenteResponde404(): void
    {
        $pagina = new PaginaDaSessao(new MostrarSessaoComRespostaPronta(null));

        $resposta = $pagina->exibir($this->requestComId('999'));

        $this->assertSame(404, $resposta->status);
    }

    private function requestComId(string $id): Request
    {
        return (new Request('GET', "/sessoes/{$id}"))->comParametrosDaRota(['id' => $id]);
    }
}
