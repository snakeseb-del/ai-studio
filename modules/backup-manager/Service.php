<?php
namespace AIStudio\Modules\BackupManager;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listBackups(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getBackup(string $id): array
    {
        $backup = $this->repository->findById($id);
        if (!$backup) {
            return ['ok' => false, 'error' => 'Backup not found'];
        }
        return ['ok' => true, 'data' => $backup];
    }

    public function createBackup(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listBackups(),
            'get' => $this->getBackup($params['id'] ?? ''),
            'create' => $this->createBackup($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}