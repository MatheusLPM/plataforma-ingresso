<?php
declare(strict_types=1);
namespace Ingressos\Compartilhado\Infraestrutura;

final readonly class Request
{
    /** @param array<string, string> $parametrosRota */
    public function __construct(
        private string $metodo,
        private string $uri,
        private array $parametrosRota = [],
    ) {}

    /** @param array<mixed> $server */
    public static function capture(array $server): self
    {
        $uri = $server['REQUEST_URI'] ?? '/';
        $metodo = $server['REQUEST_METHOD'] ?? 'GET';
        $caminho = is_string($uri) ? parse_url($uri, PHP_URL_PATH) : null;

        return new self(
            is_string($metodo) ? $metodo : 'GET',
            is_string($caminho) ? $caminho : '/',
        );
    }

    /** @param array<string, string> $parametrosRota */
    public function comParametrosDaRota(array $parametrosRota): self
    {
        return new self($this->metodo, $this->uri, $parametrosRota);
    }

    public function consulta(?string $chave = null): mixed
    {
        if ($chave === null) {
            return $_GET;
        }
        return $_GET[$chave] ?? null;
    }

    public function corpo(?string $chave = null): mixed
    {
        $bruto = file_get_contents('php://input');
        $corpo = is_string($bruto) && $bruto !== '' ? json_decode($bruto, true) : null;
        if ($chave === null) {
            return $corpo;
        }
        return is_array($corpo) ? ($corpo[$chave] ?? null) : null;
    }

    public function cabecalho(?string $chave = null): mixed
    {
        $cabecalhos = getallheaders();
        if ($chave === null) {
            return $cabecalhos;
        }
        return $cabecalhos[$chave] ?? null;
    }

    public function metodo(): string
    {
        return $this->metodo;
    }

    public function uri(): string
    {
        return $this->uri;
    }

    public function rotaParametro(string $chave): ?string
    {
        return $this->parametrosRota[$chave] ?? null;
    }
}
