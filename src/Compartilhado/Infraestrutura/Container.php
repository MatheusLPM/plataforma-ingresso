<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final class Container
{
    /** @var array<string, \Closure(self): object> */
    private array $fabricas = [];

    /** @var array<string, object> */
    private array $instancias = [];

    /** @param \Closure(self): object $fabrica */
    public function set(string $id, \Closure $fabrica): void
    {
        $this->fabricas[$id] = $fabrica;
    }

    public function has(string $id): bool
    {
        return isset($this->fabricas[$id]);
    }

    public function get(string $id): object
    {
        if (!isset($this->instancias[$id])) {
            $fabrica = $this->fabricas[$id] ?? throw new \LogicException("Servico nao registrado: {$id}");
            $this->instancias[$id] = $fabrica($this);
        }

        return $this->instancias[$id];
    }
}
