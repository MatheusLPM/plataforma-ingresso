<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\EventoDetalhado;
use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Compartilhado\Infraestrutura\Resposta;

final readonly class PaginaDeEventos
{
    public function __construct(private ListarEventos $listarEventos) {}

    public function exibir(): Resposta
    {
        $lista = $this->listarEventos->executar();

        if ($lista->eventos === []) {
            return Resposta::html('<h1>Eventos</h1><p>Nenhum evento disponível.</p>');
        }

        $itens = '';
        foreach ($lista->eventos as $evento) {
            $itens .= $this->item($evento);
        }

        return Resposta::html("<h1>Eventos</h1><ul>{$itens}</ul>");
    }

    private function item(EventoDetalhado $evento): string
    {
        $nome = htmlspecialchars($evento->nome);
        $cidade = htmlspecialchars($evento->local->cidade);

        return "<li><a href=\"/eventos/{$evento->id}\">{$nome}</a> ({$cidade})</li>";
    }
}
