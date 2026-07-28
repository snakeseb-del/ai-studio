<?php
namespace AIStudio\Modules\Scheduler;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listJobs(): array { return ['ok' => true, 'data' => $this->repository->findAll()]; }
    public function createJob(array $payload): array { return ['ok' => true, 'data' => $this->repository->create($payload)]; }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listJobs(),
            'create' => $this->createJob($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}