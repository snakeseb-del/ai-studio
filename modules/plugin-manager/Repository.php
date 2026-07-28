<?php
namespace AIStudio\Modules\PluginManager;

class Repository
{
    private array $plugins = [];

    public function __construct()
    {
        $this->plugins = [
            [
                'id' => 'plugin-search',
                'name' => 'Search Assistant',
                'version' => '1.0.0',
                'enabled' => true,
                'category' => 'productivity'
            ],
            [
                'id' => 'plugin-analytics',
                'name' => 'Usage Analytics',
                'version' => '0.9.0',
                'enabled' => false,
                'category' => 'insights'
            ]
        ];
    }

    public function findAll(): array
    {
        return $this->plugins;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->plugins as $plugin) {
            if (($plugin['id'] ?? null) === $id) {
                return $plugin;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $plugin = [
            'id' => $payload['id'] ?? 'plugin-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'New Plugin',
            'version' => $payload['version'] ?? '1.0.0',
            'enabled' => $payload['enabled'] ?? true,
            'category' => $payload['category'] ?? 'general'
        ];
        $this->plugins[] = $plugin;
        return $plugin;
    }
}