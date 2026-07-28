<?php
namespace AIStudio\Modules\UxAnalyzer;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listInsights(): array { return ['ok' => true, 'data' => $this->repository->findAll()]; }
    public function createInsight(array $payload): array { return ['ok' => true, 'data' => $this->repository->create($payload)]; }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listInsights(),
            'create' => $this->createInsight($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}