<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final readonly class Resposta
{
    /** @param array<string, string> $cabecalhos */
    public function __construct(
        public int $status,
        public array $cabecalhos,
        public string $corpo,
    ) {}

    public static function html(string $corpo, int $status = 200): self
    {
        return new self($status, ['Content-Type' => 'text/html; charset=utf-8'], $corpo);
    }

    public function send(): void
    {
        http_response_code($this->status);
        foreach ($this->cabecalhos as $nome => $valor) {
            header("{$nome}: {$valor}");
        }
        echo $this->corpo;
    }
}
