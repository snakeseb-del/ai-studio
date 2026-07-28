<?php
namespace AIStudio\Modules\Plugins;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private array $plugins = [];

    public function __construct(?ServiceContainer $c = null)
    {
        $this->plugins = [
            ['id' => 1, 'name' => 'Analytics', 'status' => 'active'],
            ['id' => 2, 'name' => 'Search', 'status' => 'inactive']
        ];
    }

    public function findAll(): array { return $this->plugins; }
    public function create(array $payload): array
    {
        $plugin = ['id' => $payload['id'] ?? (count($this->plugins) + 1), 'name' => $payload['name'] ?? 'New plugin', 'status' => $payload['status'] ?? 'inactive'];
        $this->plugins[] = $plugin;
        return $plugin;
    }
}
