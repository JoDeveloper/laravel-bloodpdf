<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Charts;

use InvalidArgumentException;

/** Run trusted PHP hooks once per static render. No callable crosses the worker boundary. */
final class ChartPlugins
{
    public const LAYERS = ['beforeDraw', 'beforeDatasetsDraw', 'afterDatasetsDraw', 'afterDraw'];

    private array $active = [];

    public function __construct(array $plugins, array $chart, private readonly int $width, private readonly int $height)
    {
        $settings = $chart['options']['plugins'] ?? [];
        if ($settings === false || ! is_array($settings)) {
            return;
        }
        foreach ($plugins as $id => [$hooks, $defaults]) {
            $options = array_key_exists($id, $settings) ? $settings[$id] : [];
            if ($options === false) {
                continue;
            }
            if (! is_array($options) || ($options !== [] && array_is_list($options))) {
                throw new InvalidArgumentException("Expected an object or false at options.plugins.$id.");
            }
            $this->active[$id] = [$hooks, array_replace_recursive($defaults, $options)];
        }
    }

    public function update(array $chart): array
    {
        foreach ($this->active as $id => [$hooks, $options]) {
            if (isset($hooks['beforeUpdate'])) {
                $chart = $hooks['beforeUpdate']($chart, $options, $this->width, $this->height);
                if (! is_array($chart)) {
                    throw new InvalidArgumentException("Plugin '$id' must return a chart array from beforeUpdate.");
                }
            }
        }

        return $chart;
    }

    public function draw(array $chart): array
    {
        $layers = [];
        foreach (self::LAYERS as $hook) {
            foreach ($this->active as $id => [$hooks, $options]) {
                if (! isset($hooks[$hook])) {
                    continue;
                }
                $commands = $hooks[$hook]($chart, $options, $this->width, $this->height);
                if (! is_array($commands) || ! array_is_list($commands)) {
                    throw new InvalidArgumentException("Expected a drawing list from $id.$hook.");
                }
                foreach ($commands as $command) {
                    $layers[$hook][] = $command;
                }
            }
        }

        return $layers;
    }
}
