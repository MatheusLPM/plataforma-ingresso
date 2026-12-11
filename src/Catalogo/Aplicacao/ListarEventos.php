<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Eventos;

readonly class ListarEventos
{
    public function __construct(private Eventos $eventos) {}

    public function executar(): ListaDeEventos
    {
        $eventos = [];
        foreach ($this->eventos->todos() as $evento) {
            $eventos[] = EventoDetalhado::criarAPartirDe($evento);
        }

        return new ListaDeEventos($eventos);
    }
}
