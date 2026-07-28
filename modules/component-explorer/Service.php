<?php
namespace AIStudio\Modules\ComponentExplorer;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listComponents(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getComponent(string $id): array
    {
        $component = $this->repository->findById($id);
        if (!$component) {
            return ['ok' => false, 'error' => 'Component not found'];
        }
        return ['ok' => true, 'data' => $component];
    }

    public function createComponent(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listComponents(),
            'get' => $this->getComponent($params['id'] ?? ''),
            'create' => $this->createComponent($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}