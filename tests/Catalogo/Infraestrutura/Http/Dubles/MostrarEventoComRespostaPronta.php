<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http\Dubles;

use Ingressos\Catalogo\Aplicacao\EventoDetalhado;
use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Dominio\EventoNaoEncontrado;

final readonly class MostrarEventoComRespostaPronta extends MostrarEvento
{
    public function __construct(private ?EventoDetalhado $evento) {}

    public function executar(int $id): EventoDetalhado
    {
        if ($this->evento === null) {
            throw new EventoNaoEncontrado("Evento {$id} nao encontrado");
        }

        return $this->evento;
    }
}
