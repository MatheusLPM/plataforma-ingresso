<?php

declare(strict_types=1);

use Ingressos\Compartilhado\Infraestrutura\Request;

require_once __DIR__ . '/../config/bootstrap.php';

$kernel = createKernel(
    getenv('APP_VERSAO') ?: 'desconhecida',
    static function (Throwable $exception): void {
        error_log((string) $exception);
    },
);

$kernel->handle(Request::capture($_SERVER))->send();
