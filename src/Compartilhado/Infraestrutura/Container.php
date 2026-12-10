<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

/**
 * Sabe montar cada serviço. Com set(), cada get() monta uma instância nova;
 * com compartilhar(), a primeira instância montada é devolvida até o fim da requisição.
 */
final class Container
{
    /** @var array<string, array{fabrica: \Closure(self): object, compartilhado: bool}> */
    private array $registros = [];

    /** @var array<string, object> */
    private array $instancias = [];

    /** @param \Closure(self): object $fabrica */
    public function set(string $id, \Closure $fabrica): void
    {
        $this->registros[$id] = ['fabrica' => $fabrica, 'compartilhado' => false];
    }

    /** @param \Closure(self): object $fabrica */
    public function compartilhar(string $id, \Closure $fabrica): void
    {
        $this->registros[$id] = ['fabrica' => $fabrica, 'compartilhado' => true];
    }

    public function has(string $id): bool
    {
        return isset($this->registros[$id]);
    }

    /**
     * @template T of object
     * @param class-string<T> $id
     * @return T
     */
    public function get(string $id): object
    {
        if (isset($this->instancias[$id])) {
            return $this->conferirTipo($id, $this->instancias[$id]);
        }

        $registro = $this->registros[$id] ?? throw new \LogicException("Servico nao registrado: {$id}");
        $servico = $this->conferirTipo($id, $registro['fabrica']($this));

        if ($registro['compartilhado']) {
            $this->instancias[$id] = $servico;
        }

        return $servico;
    }

    /**
     * @template T of object
     * @param class-string<T> $id
     * @return T
     */
    private function conferirTipo(string $id, object $servico): object
    {
        if (!$servico instanceof $id) {
            throw new \LogicException("A fabrica de {$id} devolveu " . $servico::class);
        }

        return $servico;
    }
}
