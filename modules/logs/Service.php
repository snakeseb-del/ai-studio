<?php
namespace AIStudio\Modules\Logs;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listEntries(): array { return ['ok' => true, 'data' => $this->repository->findAll()]; }
    public function getEntry(string $id): array
    {
        $entry = $this->repository->findById($id);
        if (!$entry) {
            return ['ok' => false, 'error' => 'Entry not found'];
        }
        return ['ok' => true, 'data' => $entry];
    }

    public function createEntry(array $payload): array { return ['ok' => true, 'data' => $this->repository->create($payload)]; }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listEntries(),
            'get' => $this->getEntry($params['id'] ?? ''),
            'create' => $this->createEntry($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}