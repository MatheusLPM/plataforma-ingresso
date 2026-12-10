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
            1 => new Evento(1, 'Festival de Jazz', new Local('Teatro Municipal', 'Goiânia', 1200), [
                new Sessao(1, new DateTimeImmutable('2027-03-12T20:00:00-03:00'), StatusDaSessao::AVenda, [
                    new Setor('Plateia', 12000),
                    new Setor('Balcão', 8000),
                ]),
                new Sessao(2, new DateTimeImmutable('2027-03-13T20:00:00-03:00'), StatusDaSessao::Esgotada, [
                    new Setor('Plateia', 12000),
                    new Setor('Balcão', 8000),
                ]),
            ]),
            2 => new Evento(2, 'Rock na Praça', new Local('Arena Central', 'Brasília', 15000), [
                new Sessao(3, new DateTimeImmutable('2027-04-05T21:00:00-03:00'), StatusDaSessao::AVenda, [
                    new Setor('Pista', 18000),
                    new Setor('Camarote', 45000),
                ]),
                new Sessao(4, new DateTimeImmutable('2027-04-06T21:00:00-03:00'), StatusDaSessao::AVenda, [
                    new Setor('Pista', 18000),
                    new Setor('Camarote', 45000),
                ]),
            ]),
            3 => new Evento(3, 'Orquestra Sinfônica', new Local('Sala de Concertos', 'São Paulo', 1500), [
                new Sessao(5, new DateTimeImmutable('2026-11-20T19:00:00-03:00'), StatusDaSessao::Encerrada, [
                    new Setor('Plateia', 9000),
                    new Setor('Frisa', 15000),
                ]),
                new Sessao(6, new DateTimeImmutable('2027-05-15T19:00:00-03:00'), StatusDaSessao::AVenda, [
                    new Setor('Plateia', 9000),
                    new Setor('Frisa', 15000),
                ]),
            ]),
        ];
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
