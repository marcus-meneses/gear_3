<?php

class Hooks extends Service
{
    /**
     * Registered listeners grouped by hook name and priority.
     *
     * @var array<string, array<int, list<callable>>>
     */
    private array $methodPile = [];

    protected function afterDestruct()
    {
    }

    protected function afterConstruct()
    {
    }

    public function addHook(callable $method, string $hook, int $priority = 10): bool
    {
        if (!isset($this->methodPile[$hook])) {
            $this->methodPile[$hook] = [];
        }

        foreach ($this->methodPile[$hook] as $listeners) {
            if (in_array($method, $listeners, true)) {
                if ($this->App && isset($this->App->exceptionsService)) {
                    $this->App->exceptionsService->raise('duplicateHook');
                }
                return false;
            }
        }

        $this->methodPile[$hook][$priority][] = $method;
        ksort($this->methodPile[$hook], SORT_NUMERIC);

        return true;
    }

    public function removeHook(callable $method, string $hook): bool
    {
        if (!isset($this->methodPile[$hook])) {
            return false;
        }

        foreach ($this->methodPile[$hook] as $priority => $listeners) {
            $key = array_search($method, $listeners, true);
            if ($key !== false) {
                unset($this->methodPile[$hook][$priority][$key]);
                $this->methodPile[$hook][$priority] = array_values($this->methodPile[$hook][$priority]);

                if (empty($this->methodPile[$hook][$priority])) {
                    unset($this->methodPile[$hook][$priority]);
                }

                if (empty($this->methodPile[$hook])) {
                    unset($this->methodPile[$hook]);
                }

                return true;
            }
        }

        return false;
    }

    public function hasHook(string $hook): bool
    {
        return !empty($this->methodPile[$hook]);
    }

    public function trigger(string $hook, mixed ...$args): void
    {
        if (!isset($this->methodPile[$hook])) {
            return;
        }

        foreach ($this->methodPile[$hook] as $listeners) {
            foreach ($listeners as $callback) {
                $callback(...$args);
            }
        }
    }

    public function filter(string $hook, mixed $value, mixed ...$args): mixed
    {
        if (!isset($this->methodPile[$hook])) {
            return $value;
        }

        foreach ($this->methodPile[$hook] as $listeners) {
            foreach ($listeners as $callback) {
                $value = $callback($value, ...$args);
            }
        }

        return $value;
    }
}
