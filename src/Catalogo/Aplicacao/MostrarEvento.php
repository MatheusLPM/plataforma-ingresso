<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\EventoNaoEncontrado;
use Ingressos\Catalogo\Dominio\Eventos;

readonly class MostrarEvento
{
    public function __construct(private Eventos $eventos) {}

    public function executar(int $id): EventoDetalhado
    {
        $evento = $this->eventos->buscar($id) ?? throw new EventoNaoEncontrado("Evento {$id} nao encontrado");

        $sessoes = [];
        foreach ($evento->sessoes as $sessao) {
            $sessoes[] = new SessaoDetalhada($sessao->data, $sessao->status, $sessao->setores);
        }

        return new EventoDetalhado($evento->nome, $evento->local, $sessoes);
    }
}
