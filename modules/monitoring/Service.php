<?php
namespace AIStudio\Modules\Monitoring;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listMetrics(): array { return ['ok' => true, 'data' => $this->repository->findAll()]; }
    public function getMetric(string $id): array
    {
        $metric = $this->repository->findById($id);
        if (!$metric) {
            return ['ok' => false, 'error' => 'Metric not found'];
        }
        return ['ok' => true, 'data' => $metric];
    }
    public function createMetric(array $payload): array { return ['ok' => true, 'data' => $this->repository->create($payload)]; }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listMetrics(),
            'get' => $this->getMetric($params['id'] ?? ''),
            'create' => $this->createMetric($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}