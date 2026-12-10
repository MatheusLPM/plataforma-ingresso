<?php

declare(strict_types=1);

use Ingressos\Compartilhado\Infraestrutura\Http\PaginaInicial;
use Ingressos\Compartilhado\Infraestrutura\Http\Saude;
use Ingressos\Compartilhado\Infraestrutura\Roteador;

$router = new Roteador();
$router->adicionarRota('/', 'GET', PaginaInicial::class, 'exibir');
$router->adicionarRota('/saude', 'GET', Saude::class, 'exibir');

return $router;
