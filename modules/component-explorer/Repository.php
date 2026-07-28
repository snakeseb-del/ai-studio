<?php
namespace AIStudio\Modules\ComponentExplorer;

class Repository
{
    private array $components = [];

    public function __construct()
    {
        $this->components = [
            ['id' => 'component-card', 'name' => 'Card', 'type' => 'ui'],
            ['id' => 'component-sidebar', 'name' => 'Sidebar', 'type' => 'layout']
        ];
    }

    public function findAll(): array
    {
        return $this->components;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->components as $component) {
            if (($component['id'] ?? null) === $id) {
                return $component;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $component = [
            'id' => $payload['id'] ?? 'component-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'New Component',
            'type' => $payload['type'] ?? 'ui'
        ];
        $this->components[] = $component;
        return $component;
    }
}