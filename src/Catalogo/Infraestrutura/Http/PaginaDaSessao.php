<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\MostrarSessao;
use Ingressos\Catalogo\Aplicacao\SessaoDetalhada;
use Ingressos\Catalogo\Dominio\SessaoNaoEncontrada;
use Ingressos\Catalogo\Dominio\Setor;
use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Compartilhado\Infraestrutura\Resposta;

final readonly class PaginaDaSessao
{
    public function __construct(private MostrarSessao $mostrarSessao) {}

    public function exibir(Request $request): Resposta
    {
        $id = (int) $request->rotaParametro('id');

        try {
            $sessao = $this->mostrarSessao->executar($id);
        } catch (SessaoNaoEncontrada) {
            return Resposta::html('<h1>Sessão não encontrada</h1>', 404);
        }

        return Resposta::html($this->conteudo($sessao));
    }

    private function conteudo(SessaoDetalhada $sessao): string
    {
        $data = htmlspecialchars(Formatacao::data($sessao->data));
        $status = htmlspecialchars(Formatacao::status($sessao->status));

        $setores = '';
        foreach ($sessao->setores as $setor) {
            $setores .= $this->setor($setor);
        }

        return "<h1>Sessão de {$data}</h1><p>{$status}</p><h2>Setores</h2><ul>{$setores}</ul>";
    }

    private function setor(Setor $setor): string
    {
        $nome = htmlspecialchars($setor->nome);
        $preco = htmlspecialchars(Formatacao::preco($setor->precoBaseEmCentavos));

        return "<li>{$nome}: {$preco}</li>";
    }
}
