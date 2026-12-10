<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

final readonly class Sessao
{
    /** @param list<Setor> $setores */
    public function __construct(
        public int $id,
        public \DateTimeImmutable $data,
        public StatusDaSessao $status,
        public array $setores,
    ) {}
}
