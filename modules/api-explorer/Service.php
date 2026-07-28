<?php
namespace AIStudio\Modules\ApiExplorer;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listEndpoints(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getEndpoint(string $id): array
    {
        $endpoint = $this->repository->findById($id);
        if (!$endpoint) {
            return ['ok' => false, 'error' => 'Endpoint not found'];
        }
        return ['ok' => true, 'data' => $endpoint];
    }

    public function createEndpoint(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listEndpoints(),
            'get' => $this->getEndpoint($params['id'] ?? ''),
            'create' => $this->createEndpoint($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}