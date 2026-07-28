<?php
namespace AIStudio\Modules\Context;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listSnapshots(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getSnapshot(string $id): array
    {
        $snapshot = $this->repository->findById($id);
        if (!$snapshot) {
            return ['ok' => false, 'error' => 'Snapshot not found'];
        }
        return ['ok' => true, 'data' => $snapshot];
    }

    public function createSnapshot(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listSnapshots(),
            'get' => $this->getSnapshot($params['id'] ?? ''),
            'create' => $this->createSnapshot($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}