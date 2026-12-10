<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Local;

final readonly class EventoDetalhado
{
    /** @param list<SessaoDetalhada> $sessoes */
    public function __construct(
        public string $nome,
        public Local $local,
        public array $sessoes,
    ) {}
}
