<?php

declare(strict_types=1);

use Ingressos\Catalogo\Infraestrutura\Http\PaginaDaSessao;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDeEventos;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDoEvento;
use Ingressos\Compartilhado\Infraestrutura\Http\PaginaInicial;
use Ingressos\Compartilhado\Infraestrutura\Http\Saude;
use Ingressos\Compartilhado\Infraestrutura\Roteador;

$router = new Roteador();
$router->adicionarRota('/', 'GET', PaginaInicial::class, 'exibir');
$router->adicionarRota('/saude', 'GET', Saude::class, 'exibir');
$router->adicionarRota('/eventos', 'GET', PaginaDeEventos::class, 'exibir');
$router->adicionarRota('/eventos/{id}', 'GET', PaginaDoEvento::class, 'exibir');
$router->adicionarRota('/sessoes/{id}', 'GET', PaginaDaSessao::class, 'exibir');

return $router;
