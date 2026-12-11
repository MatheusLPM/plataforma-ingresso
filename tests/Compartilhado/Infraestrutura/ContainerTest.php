<?php

declare(strict_types=1);

namespace Ingressos\Testes\Compartilhado\Infraestrutura;

use Ingressos\Compartilhado\Infraestrutura\Container;
use PHPUnit\Framework\TestCase;

class ContainerTest extends TestCase
{
    public function testSetMontaUmaInstanciaNovaACadaPedido(): void
    {
        $container = new Container();
        $container->set(\stdClass::class, function () {
            return new \stdClass();
        });

        $primeira = $container->get(\stdClass::class);
        $segunda = $container->get(\stdClass::class);

        $this->assertNotSame($primeira, $segunda);
    }

    public function testCompartilharDevolveAMesmaInstancia(): void
    {
        $container = new Container();
        $container->compartilhar(\stdClass::class, function () {
            return new \stdClass();
        });

        $primeira = $container->get(\stdClass::class);
        $segunda = $container->get(\stdClass::class);

        $this->assertSame($primeira, $segunda);
    }

    public function testFabricaRecebeOContainerParaMontarDependencias(): void
    {
        $container = new Container();
        $container->compartilhar(\stdClass::class, function () {
            return new \stdClass();
        });
        $container->set(\ArrayObject::class, function (Container $container) {
            return new \ArrayObject([$container->get(\stdClass::class)]);
        });

        $lista = $container->get(\ArrayObject::class);

        $this->assertSame($container->get(\stdClass::class), $lista[0]);
    }

    public function testHasDizSeOServicoEstaRegistrado(): void
    {
        $container = new Container();
        $container->set(\stdClass::class, function () {
            return new \stdClass();
        });

        $this->assertTrue($container->has(\stdClass::class));
        $this->assertFalse($container->has(\ArrayObject::class));
    }

    public function testServicoNaoRegistradoLancaExcecao(): void
    {
        $container = new Container();

        $this->expectException(\LogicException::class);

        $container->get(\stdClass::class);
    }

    public function testFabricaQueDevolveOTipoErradoLancaExcecao(): void
    {
        $container = new Container();
        $container->set(\ArrayObject::class, function () {
            return new \stdClass();
        });

        $this->expectException(\LogicException::class);

        $container->get(\ArrayObject::class);
    }
}
