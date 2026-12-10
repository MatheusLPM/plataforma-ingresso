<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use DateTimeImmutable;
use Ingressos\Catalogo\Dominio\Setor;
use Ingressos\Catalogo\Dominio\StatusDaSessao;

final readonly class SessaoDetalhada
{
    /** @param list<Setor> $setores */
    public function __construct(
        public DateTimeImmutable $data,
        public StatusDaSessao $status,
        public array $setores,
    ) {}
}
