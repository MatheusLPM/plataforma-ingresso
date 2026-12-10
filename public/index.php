<?php

declare(strict_types=1);

use Ingressos\Compartilhado\Infraestrutura\Container;
use Ingressos\Compartilhado\Infraestrutura\Http\PaginaInicial;
use Ingressos\Compartilhado\Infraestrutura\Http\Saude;
use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Compartilhado\Infraestrutura\Resposta;
use Ingressos\Compartilhado\Infraestrutura\Roteador;

require __DIR__ . '/../vendor/autoload.php';

try {
    $container = new Container();
    $versao = getenv('APP_VERSAO') ?: 'desconhecida';

    $container->set(PaginaInicial::class, function () {
        return new PaginaInicial();
    });
    $container->set(Saude::class, function () use ($versao) {
        return new Saude($versao);
    });

    $roteador = require __DIR__ . '/../config/rotas.php';
    if (!$roteador instanceof Roteador) {
        throw new LogicException('config/rotas.php deve devolver o Roteador');
    }

    $rota = $roteador->dispatch(Request::capture($_SERVER));

    $resposta = new Resposta(404, ['Content-Type' => 'text/html; charset=utf-8'], 'Pagina nao encontrada');

    if ($rota['status'] === 405) {
        $resposta = new Resposta(405, ['Allow' => implode(', ', $rota['metodosPermitidos'])], 'Metodo nao permitido');
    }

    if ($rota['status'] === 200) {
        $handler = $container->get($rota['controller']);
        $action = $rota['action'];
        $resposta = $handler->$action($rota['request']);
    }

    if (!$resposta instanceof Resposta) {
        throw new LogicException("{$rota['controller']}::{$rota['action']} deve devolver Resposta");
    }
} catch (Throwable $e) {
    error_log((string) $e);
    $resposta = new Resposta(500, [], 'Erro interno do servidor');
}

$resposta->send();
