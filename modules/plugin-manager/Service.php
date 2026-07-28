<?php
namespace AIStudio\Modules\PluginManager;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listPlugins(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getPlugin(string $id): array
    {
        $plugin = $this->repository->findById($id);
        if (!$plugin) {
            return ['ok' => false, 'error' => 'Plugin not found'];
        }
        return ['ok' => true, 'data' => $plugin];
    }

    public function createPlugin(array $payload): array
    {
        $plugin = $this->repository->create($payload);
        return ['ok' => true, 'data' => $plugin];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listPlugins(),
            'get' => $this->getPlugin($params['id'] ?? ''),
            'create' => $this->createPlugin($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}