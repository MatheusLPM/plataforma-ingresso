<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura\Http;

use Ingressos\Compartilhado\Infraestrutura\Http\Saude;
use Ingressos\Compartilhado\Infraestrutura\Request;
use PHPUnit\Framework\TestCase;

class SaudeTest extends TestCase
{
    public function testSaudeRespondeJsonComVersao(): void
    {
        $resposta = (new Saude('teste'))->exibir(new Request('GET', '/saude'));

        $this->assertSame(200, $resposta->status);
        $this->assertSame('application/json', $resposta->cabecalhos['Content-Type']);
        $this->assertSame(['status' => 'ok', 'versao' => 'teste'], json_decode($resposta->corpo, true));
    }
}
