<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura;

use Ingressos\Compartilhado\Infraestrutura\Request;
use Ingressos\Compartilhado\Infraestrutura\Resposta;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../../config/bootstrap.php';

class KernelTest extends TestCase
{
    private function handle(string $metodo, string $uri): Resposta
    {
        $kernel = createKernel('teste', static function (\Throwable $e): void {
            throw $e;
        });

        return $kernel->handle(new Request($metodo, $uri));
    }

    public function testRaizRespondePaginaInicial(): void
    {
        $resposta = $this->handle('GET', '/');

        $this->assertSame(200, $resposta->status);
        $this->assertSame('pagina inicial', $resposta->corpo);
    }

    public function testSaudeRespondeComVersao(): void
    {
        $resposta = $this->handle('GET', '/saude');

        $this->assertSame(200, $resposta->status);
        $this->assertSame(['status' => 'ok', 'versao' => 'teste'], json_decode($resposta->corpo, true));
    }

    public function testCaminhoDesconhecidoResponde404(): void
    {
        $this->assertSame(404, $this->handle('GET', '/caminhodesconhecido')->status);
    }

    public function testMetodoErradoResponde405ComAllow(): void
    {
        $resposta = $this->handle('DELETE', '/saude');

        $this->assertSame(405, $resposta->status);
        $this->assertSame('GET', $resposta->cabecalhos['Allow']);
    }
}
