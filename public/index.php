<?php

declare(strict_types=1);

use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Aplicacao\MostrarSessao;
use Ingressos\Catalogo\Dominio\Eventos;
use Ingressos\Catalogo\Infraestrutura\EventosEmMemoria;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDaSessao;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDeEventos;
use Ingressos\Catalogo\Infraestrutura\Http\PaginaDoEvento;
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

    $container->compartilhar(Eventos::class, function () {
        return new EventosEmMemoria();
    });
    $container->set(ListarEventos::class, function (Container $container) {
        return new ListarEventos($container->get(Eventos::class));
    });
    $container->set(MostrarEvento::class, function (Container $container) {
        return new MostrarEvento($container->get(Eventos::class));
    });
    $container->set(MostrarSessao::class, function (Container $container) {
        return new MostrarSessao($container->get(Eventos::class));
    });
    $container->set(PaginaDeEventos::class, function (Container $container) {
        return new PaginaDeEventos($container->get(ListarEventos::class));
    });
    $container->set(PaginaDoEvento::class, function (Container $container) {
        return new PaginaDoEvento($container->get(MostrarEvento::class));
    });
    $container->set(PaginaDaSessao::class, function (Container $container) {
        return new PaginaDaSessao($container->get(MostrarSessao::class));
    });

    $roteador = require __DIR__ . '/../config/rotas.php';
    if (!$roteador instanceof Roteador) {
        throw new LogicException('config/rotas.php deve devolver o Roteador');
    }

    $rota = $roteador->dispatch(Request::capture($_SERVER));

    $resposta = Resposta::html('Pagina nao encontrada', 404);

    if ($rota['status'] === 405) {
        $resposta = new Resposta(405, ['Allow' => implode(', ', $rota['metodosPermitidos'])], 'Metodo nao permitido');
    }

    if ($rota['status'] === 200) {
        $controller = $rota['controller'];
        if (!class_exists($controller)) {
            throw new LogicException("Controller da rota nao existe: {$controller}");
        }
        $handler = $container->get($controller);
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
