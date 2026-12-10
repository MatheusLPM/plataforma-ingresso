<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura\Http;

use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Compartilhado\Infraestrutura\Resposta;

final readonly class Saude
{
    public function __construct(private string $versao) {}

    public function exibir(Request $request): Resposta
    {
        return new Resposta(
            200,
            ['Content-Type' => 'application/json'],
            json_encode(['status' => 'ok', 'versao' => $this->versao], JSON_THROW_ON_ERROR),
        );
    }
}
