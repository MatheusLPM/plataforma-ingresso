<?php

declare(strict_types=1);

namespace Ingressos\Testes\Catalogo\Infraestrutura\Http\Dubles;

use Ingressos\Catalogo\Aplicacao\MostrarSessao;
use Ingressos\Catalogo\Aplicacao\SessaoDetalhada;
use Ingressos\Catalogo\Dominio\SessaoNaoEncontrada;

final readonly class MostrarSessaoComRespostaPronta extends MostrarSessao
{
    public function __construct(private ?SessaoDetalhada $sessao) {}

    public function executar(int $sessaoId): SessaoDetalhada
    {
        if ($this->sessao === null) {
            throw new SessaoNaoEncontrada("Sessao {$sessaoId} nao encontrada");
        }

        return $this->sessao;
    }
}
