<?php
namespace AIStudio\Modules\ModelManager;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository($c);
    }

    public function getViewData(): array
    {
        return ['models' => $this->repository->findAll()];
    }

    public function createModel(string $name, string $provider, array $meta = []): array
    {
        $created = $this->repository->create([
            'name' => $name,
            'provider' => $provider,
            'meta' => $meta
        ]);
        return ['ok' => true, 'data' => $created];
    }

    public function listModels(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getModel(string $id): array
    {
        $model = $this->repository->findById($id);
        if (!$model) {
            return ['ok' => false, 'error' => 'Model not found'];
        }
        return ['ok' => true, 'data' => $model];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'create' => $this->createModel($params['name'] ?? '', $params['provider'] ?? 'unknown', $params['meta'] ?? []),
            'list' => $this->listModels(),
            'get' => $this->getModel($params['id'] ?? ''),
            default => ['ok' => false, 'error' => 'Unknown action']
        };
    }
}
