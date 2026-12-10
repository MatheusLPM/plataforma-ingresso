<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final readonly class Kernel
{
    /** @param \Closure(\Throwable): void $reportarErro */
    public function __construct(
        private Roteador $roteador,
        private Container $container,
        private \Closure $reportarErro,
    ) {}

    public function handle(Request $request): Resposta
    {
        try {
            $rota = $this->roteador->dispatch($request);

            if ($rota['status'] === 405) {
                return new Resposta(405, ['Allow' => implode(', ', $rota['metodosPermitidos'])], 'Metodo nao permitido');
            }

            if ($rota['status'] === 404) {
                return new Resposta(404, ['Content-Type' => 'text/html; charset=utf-8'], 'Pagina nao encontrada');
            }

            $resposta = $this->container->get($rota['controller'])->{$rota['action']}($rota['request']);
            if (!$resposta instanceof Resposta) {
                throw new \LogicException("{$rota['controller']}::{$rota['action']} deve devolver Resposta");
            }

            return $resposta;
        } catch (\Throwable $e) {
            ($this->reportarErro)($e);

            return new Resposta(500, [], 'Erro interno do servidor');
        }
    }
}
