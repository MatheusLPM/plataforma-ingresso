<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use DateTimeImmutable;
use Ingressos\Catalogo\Dominio\Sessao;
use Ingressos\Catalogo\Dominio\Setor;
use Ingressos\Catalogo\Dominio\StatusDaSessao;

final readonly class SessaoDetalhada
{
    /** @param list<Setor> $setores */
    public function __construct(
        public int $id,
        public DateTimeImmutable $data,
        public StatusDaSessao $status,
        public array $setores,
    ) {}

    public static function criarAPartirDe(Sessao $sessao): self
    {
        return new self($sessao->id, $sessao->data, $sessao->status, $sessao->setores);
    }
}
