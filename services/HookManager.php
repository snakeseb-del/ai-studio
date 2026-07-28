<?php
namespace AIStudio\Services;

class HookManager
{
    /** @var array<string, list<callable>> */
    private array $hooks = [];

    public function add(string $hookName, callable $listener): void
    {
        $this->hooks[$hookName][] = $listener;
    }

    public function run(string $hookName, ...$args): void
    {
        foreach ($this->hooks[$hookName] ?? [] as $listener) {
            try { call_user_func_array($listener, $args); } catch (\Throwable $e) { }
        }
    }

    public function getRegisteredHooks(): array
    {
        return array_keys($this->hooks);
    }
}
