<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

class Resposta
{
    private const int STATUS_OK = 200;
    private const int STATUS_NOT_FOUND = 404;

    /** @return array{status: int, tipo: string, corpo: string} */
    public function responder(string $caminho, string $versao): array
    {
        if ($caminho === '/') {
            return ['status' => self::STATUS_OK, 'corpo' => 'pagina inicial'];
        }
    
        if ($caminho === '/saude') {
            return ['status' => self::STATUS_OK, 'corpo' => json_encode(['status' => 'ok', 'versao' => $versao], JSON_THROW_ON_ERROR)];
        }
        return ['status' => self::STATUS_NOT_FOUND, 'corpo' => 'pagina nao encontrada'];
    }
}
