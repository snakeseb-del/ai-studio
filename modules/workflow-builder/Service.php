<?php
namespace AIStudio\Modules\WorkflowBuilder;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listWorkflows(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getWorkflow(string $id): array
    {
        $workflow = $this->repository->findById($id);
        if (!$workflow) {
            return ['ok' => false, 'error' => 'Workflow not found'];
        }
        return ['ok' => true, 'data' => $workflow];
    }

    public function createWorkflow(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listWorkflows(),
            'get' => $this->getWorkflow($params['id'] ?? ''),
            'create' => $this->createWorkflow($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}