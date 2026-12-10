<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final class Roteador
{
    /** @var list<array{metodo: string, padrao: string, controller: string, action: string}> */
    protected array $rotas = [];

    public function adicionarRota(string $uri, string $metodo, string $controller, string $action): void
    {
        $this->rotas[] = [
            'metodo' => strtoupper($metodo),
            'padrao' => $this->normalizarRota($uri),
            'controller' => $controller,
            'action' => $action,
        ];
    }

    /** @return array{status: int, controller: string, action: string, request: Request, metodosPermitidos: list<string>} */
    public function dispatch(Request $request): array
    {
        $uri = $this->normalizarCaminho($request->uri());
        $metodo = strtoupper($request->metodo());
        $metodosPermitidos = [];

        foreach ($this->rotas as $rota) {
            $parametros = $this->combinarRota($uri, $rota['padrao']);
            if ($parametros === null) {
                continue;
            }

            if ($rota['metodo'] !== $metodo) {
                $metodosPermitidos[] = $rota['metodo'];
                continue;
            }

            return [
                'status' => 200,
                'controller' => $rota['controller'],
                'action' => $rota['action'],
                'request' => $request->comParametrosDaRota($parametros),
                'metodosPermitidos' => [],
            ];
        }

        return [
            'status' => $metodosPermitidos !== [] ? 405 : 404,
            'controller' => '',
            'action' => '',
            'request' => $request,
            'metodosPermitidos' => array_values(array_unique($metodosPermitidos)),
        ];
    }

    /** @return array<string, string>|null */
    private function combinarRota(string $uri, string $padrao): ?array
    {
        if (preg_match($padrao, $uri, $matches) !== 1) {
            return null;
        }

        $parametros = [];
        foreach ($matches as $nome => $valor) {
            if (is_string($nome)) {
                $parametros[$nome] = rawurldecode($valor);
            }
        }

        return $parametros;
    }

    private function normalizarRota(string $uri): string
    {
        $padrao = preg_replace(
            ['#\{(\w+):([^}]+)\}#', '#\{(\w+)\}#'],
            ['(?P<$1>$2)', '(?P<$1>[^/]+)'],
            $this->normalizarCaminho($uri)
        ) ?? throw new \LogicException("Rota inválida: {$uri}");

        return '#^' . $padrao . '$#';
    }

    private function normalizarCaminho(string $uri): string
    {
        $semBarraFinal = rtrim($uri, '/');

        return $semBarraFinal === '' ? '/' : $semBarraFinal;
    }
}
