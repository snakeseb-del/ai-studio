<?php
namespace AIStudio\Modules\Documentation;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listDocs(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getDoc(string $id): array
    {
        $doc = $this->repository->findById($id);
        if (!$doc) {
            return ['ok' => false, 'error' => 'Doc not found'];
        }
        return ['ok' => true, 'data' => $doc];
    }

    public function createDoc(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listDocs(),
            'get' => $this->getDoc($params['id'] ?? ''),
            'create' => $this->createDoc($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}