<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http\Dubles;

use Ingressos\Catalogo\Aplicacao\EventoDetalhado;
use Ingressos\Catalogo\Aplicacao\ListaDeEventos;
use Ingressos\Catalogo\Aplicacao\ListarEventos;

/** Dublê de teste (Stub): devolve sempre os eventos recebidos no construtor. */
final readonly class ListarEventosComRespostaPronta extends ListarEventos
{
    /** @param list<EventoDetalhado> $eventos */
    public function __construct(private array $eventos) {}

    public function executar(): ListaDeEventos
    {
        return new ListaDeEventos($this->eventos);
    }
}
