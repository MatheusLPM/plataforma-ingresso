<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura\Http;

use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Compartilhado\Infraestrutura\Resposta;

final class PaginaInicial
{
    public function exibir(Request $request): Resposta
    {
        return new Resposta(200, ['Content-Type' => 'text/html; charset=utf-8'], 'pagina inicial');
    }
}
