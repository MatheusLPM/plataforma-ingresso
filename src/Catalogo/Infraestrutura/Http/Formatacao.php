<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use DateTimeImmutable;
use Ingressos\Catalogo\Dominio\StatusDaSessao;

/** Converte valores do Catálogo em texto para as páginas. Não escapa: quem monta o HTML escapa. */
final class Formatacao
{
    private const array ROTULOS_DE_STATUS = [
        'a_venda' => 'À venda',
        'esgotada' => 'Esgotada',
        'encerrada' => 'Encerrada',
    ];

    public static function preco(int $centavos): string
    {
        return 'R$ ' . number_format($centavos / 100, 2, ',', '.');
    }

    public static function data(DateTimeImmutable $data): string
    {
        return $data->format('d/m/Y H:i');
    }

    public static function status(StatusDaSessao $status): string
    {
        return self::ROTULOS_DE_STATUS[$status->value];
    }
}
