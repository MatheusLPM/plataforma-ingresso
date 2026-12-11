<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\EventoDetalhado;
use Ingressos\Catalogo\Aplicacao\MostrarEvento;
use Ingressos\Catalogo\Aplicacao\SessaoDetalhada;
use Ingressos\Catalogo\Dominio\EventoNaoEncontrado;
use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Compartilhado\Infraestrutura\Resposta;

final readonly class PaginaDoEvento
{
    public function __construct(private MostrarEvento $mostrarEvento) {}

    public function exibir(Request $request): Resposta
    {
        $id = (int) $request->rotaParametro('id');

        try {
            $evento = $this->mostrarEvento->executar($id);
        } catch (EventoNaoEncontrado) {
            return Resposta::html('<h1>Evento não encontrado</h1>', 404);
        }

        return Resposta::html($this->conteudo($evento));
    }

    private function conteudo(EventoDetalhado $evento): string
    {
        $nome = htmlspecialchars($evento->nome);
        $local = htmlspecialchars("{$evento->local->nome}, {$evento->local->cidade}");

        $sessoes = '';
        foreach ($evento->sessoes as $sessao) {
            $sessoes .= $this->sessao($sessao);
        }

        return "<h1>{$nome}</h1><p>{$local}</p><h2>Sessões</h2><ul>{$sessoes}</ul>";
    }

    private function sessao(SessaoDetalhada $sessao): string
    {
        $data = htmlspecialchars(Formatacao::data($sessao->data));
        $status = htmlspecialchars(Formatacao::status($sessao->status));

        return "<li><a href=\"/sessoes/{$sessao->id}\">{$data}</a> ({$status})</li>";
    }
}
