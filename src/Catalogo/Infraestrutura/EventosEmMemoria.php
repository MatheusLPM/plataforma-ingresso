<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura;

use DateTimeImmutable;
use Ingressos\Catalogo\Dominio\Evento;
use Ingressos\Catalogo\Dominio\Eventos;
use Ingressos\Catalogo\Dominio\Local;
use Ingressos\Catalogo\Dominio\Sessao;
use Ingressos\Catalogo\Dominio\Setor;
use Ingressos\Catalogo\Dominio\StatusDaSessao;

final class EventosEmMemoria implements Eventos
{
    /** @var array<int, Evento> */
    private array $eventos;

    public function __construct()
    {
        $this->eventos = [
            1 => $this->criarEvento(
                1,
                'Festival de Jazz',
                new Local('Teatro Municipal', 'Goiânia', 1200),
                ['Plateia' => 12000, 'Balcão' => 8000],
                [
                    [1, '2027-03-12T20:00:00-03:00', StatusDaSessao::AVenda],
                    [2, '2027-03-13T20:00:00-03:00', StatusDaSessao::Esgotada],
                ],
            ),
            2 => $this->criarEvento(
                2,
                'Rock na Praça',
                new Local('Arena Central', 'Brasília', 15000),
                ['Pista' => 18000, 'Camarote' => 45000],
                [
                    [3, '2027-04-05T21:00:00-03:00', StatusDaSessao::AVenda],
                    [4, '2027-04-06T21:00:00-03:00', StatusDaSessao::AVenda],
                ],
            ),
            3 => $this->criarEvento(
                3,
                'Orquestra Sinfônica',
                new Local('Sala de Concertos', 'São Paulo', 1500),
                ['Plateia' => 9000, 'Frisa' => 15000],
                [
                    [5, '2026-11-20T19:00:00-03:00', StatusDaSessao::Encerrada],
                    [6, '2027-05-15T19:00:00-03:00', StatusDaSessao::AVenda],
                ],
            ),
        ];
    }

    /**
     * Monta o mock de eventos para evitar repeticao de codigo.
     *
     * @param array<string, int> $setores nome do setor => preço base em centavos
     * @param list<array{int, string, StatusDaSessao}> $sessoes cada sessão: [id, data, status]
     */
    private function criarEvento(int $id, string $nome, Local $local, array $setores, array $sessoes): Evento
    {
        $setoresDaSessao = [];
        foreach ($setores as $nomeDoSetor => $precoEmCentavos) {
            $setoresDaSessao[] = new Setor($nomeDoSetor, $precoEmCentavos);
        }

        $sessoesDoEvento = [];
        foreach ($sessoes as $dadosDaSessao) {
            [$sessaoId, $data, $status] = $dadosDaSessao;
            $sessoesDoEvento[] = new Sessao($sessaoId, new DateTimeImmutable($data), $status, $setoresDaSessao);
        }

        return new Evento($id, $nome, $local, $sessoesDoEvento);
    }

    public function todos(): array
    {
        return array_values($this->eventos);
    }

    public function buscar(int $id): ?Evento
    {
        return $this->eventos[$id] ?? null;
    }

    public function sessao(int $sessaoId): ?Sessao
    {
        foreach ($this->eventos as $evento) {
            foreach ($evento->sessoes as $sessao) {
                if ($sessao->id === $sessaoId) {
                    return $sessao;
                }
            }
        }

        return null;
    }
}
