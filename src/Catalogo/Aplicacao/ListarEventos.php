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
            $sessoes = [];
            foreach ($evento->sessoes as $sessao) {
                $sessoes[] = new SessaoDetalhada($sessao->data, $sessao->status, $sessao->setores);
            }
            $eventos[] = new EventoDetalhado($evento->nome, $evento->local, $sessoes);
        }

        return new ListaDeEventos($eventos);
    }
}
