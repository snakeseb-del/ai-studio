<?php
namespace AIStudio\Modules\Marketplace;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listItems(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getItem(string $id): array
    {
        $item = $this->repository->findById($id);
        if (!$item) {
            return ['ok' => false, 'error' => 'Item not found'];
        }
        return ['ok' => true, 'data' => $item];
    }

    public function createItem(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listItems(),
            'get' => $this->getItem($params['id'] ?? ''),
            'create' => $this->createItem($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}