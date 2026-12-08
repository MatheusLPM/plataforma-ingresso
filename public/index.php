<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';

use Ingressos\Compartilhado\Infraestrutura\Resposta;

try {
    $caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $resposta = new Resposta();
    $resultado = $resposta->responder($caminho, getenv('APP_VERSAO') ?: 'dev');
    header('Content-Type: application/json');
    http_response_code($resultado['status']);
    echo $resultado['corpo'];
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo 'Erro interno do servidor';
    exit;
}