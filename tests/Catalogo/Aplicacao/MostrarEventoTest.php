<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Aplicacao;

use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Dominio\EventoNaoEncontrado;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;
use PHPUnit\Framework\TestCase;

class MostrarEventoTest extends TestCase
{
    public function testEventoExistenteTrazSessoesESetoresComPreco(): void
    {
        $mostrar = new MostrarEvento(new EventosEmMemoria());

        $evento = $mostrar->executar(1);

        $this->assertSame('Festival de Jazz', $evento->nome);
        $this->assertCount(2, $evento->sessoes);
        $this->assertSame(12000, $evento->sessoes[0]->setores[0]->precoBaseEmCentavos);
    }

    public function testEventoInexistenteLancaEventoNaoEncontrado(): void
    {
        $mostrar = new MostrarEvento(new EventosEmMemoria());

        $this->expectException(EventoNaoEncontrado::class);

        $mostrar->executar(999);
    }
}
