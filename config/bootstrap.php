<?php

declare(strict_types=1);

use Ingressos\Compartilhado\Infraestrutura\Container;
use Ingressos\Compartilhado\Infraestrutura\Http\PaginaInicial;
use Ingressos\Compartilhado\Infraestrutura\Http\Saude;
use Ingressos\Compartilhado\Infraestrutura\Kernel;
use Ingressos\Compartilhado\Infraestrutura\Roteador;

require_once __DIR__ . '/../vendor/autoload.php';

/** @param Closure(Throwable): void $reportarErro */
function createKernel(string $versao, Closure $reportarErro): Kernel
{
    $roteador = require __DIR__ . '/rotas.php';
    if (!$roteador instanceof Roteador) {
        throw new LogicException('config/rotas.php deve devolver o Roteador');
    }

    $container = new Container();
    $container->set(PaginaInicial::class, fn () => new PaginaInicial());
    $container->set(Saude::class, fn () => new Saude($versao));

    return new Kernel($roteador, $container, $reportarErro);
}
