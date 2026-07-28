<?php
namespace AIStudio\Modules\Registry;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listEntries(): array { return ['ok' => true, 'data' => $this->repository->findAll()]; }
    public function createEntry(array $payload): array { return ['ok' => true, 'data' => $this->repository->create($payload)]; }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listEntries(),
            'create' => $this->createEntry($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}