<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Dominio\Local;

final readonly class EventoDetalhado
{
    /** @param list<SessaoDetalhada> $sessoes */
    public function __construct(
        public int $id,
        public string $nome,
        public Local $local,
        public array $sessoes,
    ) {}

    public static function criarAPartirDe(Evento $evento): self
    {
        $sessoes = [];
        foreach ($evento->sessoes as $sessao) {
            $sessoes[] = SessaoDetalhada::criarAPartirDe($sessao);
        }

        return new self($evento->id, $evento->nome, $evento->local, $sessoes);
    }
}
