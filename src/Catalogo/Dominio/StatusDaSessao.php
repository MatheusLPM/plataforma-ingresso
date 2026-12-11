<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

enum StatusDaSessao: string
{
    case AVenda = 'a_venda';
    case Esgotada = 'esgotada';
    case Encerrada = 'encerrada';

    public function aceitaCompra(): bool
    {
        return $this === self::AVenda;
    }
}
