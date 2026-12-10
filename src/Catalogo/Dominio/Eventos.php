<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

interface Eventos
{
    /** @return list<Evento> */
    public function todos(): array;

    public function buscar(int $id): ?Evento;

    public function sessao(int $sessaoId): ?Sessao;
}
