<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

final readonly class ListaDeEventos
{
    /** @param list<EventoDetalhado> $eventos */
    public function __construct(public array $eventos) {}
}
