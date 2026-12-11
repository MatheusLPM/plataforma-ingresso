<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Aplicacao;

use Ingressos\Catalogo\Aplicacao\MostrarSessao;
use Ingressos\Catalogo\Dominio\SessaoNaoEncontrada;
use Ingressos\Catalogo\Dominio\StatusDaSessao;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;
use PHPUnit\Framework\TestCase;

class MostrarSessaoTest extends TestCase
{
    public function testSessaoExistenteTrazStatusESetores(): void
    {
        $mostrar = new MostrarSessao(new EventosEmMemoria());

        $sessao = $mostrar->executar(2);

        $this->assertSame(StatusDaSessao::Esgotada, $sessao->status);
        $this->assertCount(2, $sessao->setores);
    }

    public function testSessaoInexistenteLancaSessaoNaoEncontrada(): void
    {
        $mostrar = new MostrarSessao(new EventosEmMemoria());

        $this->expectException(SessaoNaoEncontrada::class);

        $mostrar->executar(999);
    }
}
