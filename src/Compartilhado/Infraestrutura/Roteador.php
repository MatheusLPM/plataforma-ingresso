<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final class Roteador
{
    /** @var list<array{metodo: string, segmentos: list<string>, controller: string, action: string}> */
    private array $rotas = [];

    public function adicionarRota(string $uri, string $metodo, string $controller, string $action): void
    {
        $this->rotas[] = [
            'metodo' => strtoupper($metodo),
            'segmentos' => $this->segmentos($uri),
            'controller' => $controller,
            'action' => $action,
        ];
    }

    /** @return array{status: int, controller: string, action: string, request: Request, metodosPermitidos: list<string>} */
    public function dispatch(Request $request): array
    {
        $caminho = $this->segmentos($request->uri());
        $metodo = strtoupper($request->metodo());
        $metodosPermitidos = [];

        foreach ($this->rotas as $rota) {
            $parametros = $this->combinarRota($caminho, $rota['segmentos']);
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

    /**
     * Compara o caminho com a rota, pedaço por pedaço. Um pedaço como {id} aceita só dígitos.
     *
     * @param list<string> $caminho
     * @param list<string> $rota
     * @return array<string, string>|null os parâmetros da rota, ou null se não casar
     */
    private function combinarRota(array $caminho, array $rota): ?array
    {
        if (count($caminho) !== count($rota)) {
            return null;
        }

        $parametros = [];
        foreach ($rota as $posicao => $pedacoDaRota) {
            $pedacoDoCaminho = $caminho[$posicao];

            if (str_starts_with($pedacoDaRota, '{') && str_ends_with($pedacoDaRota, '}')) {
                // ponytail: todo parâmetro é um id numérico; se aparecer um slug, a rota passa a dizer o tipo
                if (!ctype_digit($pedacoDoCaminho)) {
                    return null;
                }
                $nome = substr($pedacoDaRota, 1, -1);
                $parametros[$nome] = $pedacoDoCaminho;
                continue;
            }

            if ($pedacoDaRota !== $pedacoDoCaminho) {
                return null;
            }
        }

        return $parametros;
    }

    /**
     * "/eventos/42/?pagina=2" vira ["eventos", "42"]: sem query string, sem barras nas pontas.
     *
     * @return list<string>
     */
    private function segmentos(string $uri): array
    {
        $caminho = parse_url($uri, PHP_URL_PATH);
        if (!is_string($caminho)) {
            return [];
        }

        $caminho = trim($caminho, '/');
        if ($caminho === '') {
            return [];
        }

        $segmentos = [];
        foreach (explode('/', $caminho) as $pedaco) {
            $segmentos[] = rawurldecode($pedaco);
        }

        return $segmentos;
    }
}
