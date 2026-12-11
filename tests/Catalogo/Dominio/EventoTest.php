<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Dominio;

use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Dominio\Local;
use PHPUnit\Framework\TestCase;

class EventoTest extends TestCase
{
    public function testEventoDeveTerIdENome(): void
    {
        $evento = new Evento(
            id: 1,
            nome: 'Concerto de Rock',
            local: new Local('Estádio XYZ', 'Goiânia', 50000),
            sessoes: [],
        );

        $this->assertSame(1, $evento->id);
        $this->assertSame('Concerto de Rock', $evento->nome);
    }
}
