<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Only application code registers extensions. A chart can select one by name. */
final class ChartRegistry
{
    private array $controllers = [];

    private array $adapters = [];

    private array $plugins = [];

    public function registerPlugin(string $id, array $hooks, array $defaults = []): void
    {
        self::checkName($id);
        if (isset($this->plugins[$id]) || in_array($id, ['title', 'subtitle', 'legend', 'tooltip', 'filler', 'annotation', 'datalabels'], true)) {
            throw new InvalidArgumentException("Chart plugin '$id' already exists.");
        }
        if ($hooks === []) {
            throw new InvalidArgumentException("Chart plugin '$id' needs at least one hook.");
        }
        foreach ($hooks as $name => $callback) {
            if (! in_array($name, ['beforeUpdate', ...ChartPlugins::LAYERS], true) || ! is_callable($callback)) {
                throw new InvalidArgumentException("Invalid hook '$name' for chart plugin '$id'.");
            }
        }
        $this->plugins[$id] = [$hooks, $defaults];
    }

    public function plugins(): array
    {
        return $this->plugins;
    }

    /** @param callable(array, int, int): array $controller */
    public function registerController(string $name, callable $controller): void
    {
        self::checkName($name);
        if (ChartJs::isBuiltIn($name) || isset($this->controllers[$name])) {
            throw new InvalidArgumentException("Chart controller '$name' already exists.");
        }
        $this->controllers[$name] = $controller;
    }

    public function registerDateAdapter(string $name, ChartDateAdapter $adapter): void
    {
        self::checkName($name);
        if (isset($this->adapters[$name])) {
            throw new InvalidArgumentException("Chart date adapter '$name' already exists.");
        }
        $this->adapters[$name] = $adapter;
    }

    public function controller(string $name): ?callable
    {
        return $this->controllers[$name] ?? null;
    }

    public function dateAdapter(string $name): ChartDateAdapter
    {
        return $this->adapters[$name] ?? throw new InvalidArgumentException("Unknown chart date adapter '$name'.");
    }

    private static function checkName(string $name): void
    {
        if (! preg_match('/^[a-zA-Z][a-zA-Z0-9_.-]{0,63}$/D', $name)) {
            throw new InvalidArgumentException('Invalid chart extension name.');
        }
    }
}
