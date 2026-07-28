<?php
namespace AIStudio\Modules\AgentManager;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listAgents(): array
    {
        return ['ok' => true, 'data' => $this->repository->findAll()];
    }

    public function getAgent(string $id): array
    {
        $agent = $this->repository->findById($id);
        if (!$agent) {
            return ['ok' => false, 'error' => 'Agent not found'];
        }
        return ['ok' => true, 'data' => $agent];
    }

    public function createAgent(array $payload): array
    {
        return ['ok' => true, 'data' => $this->repository->create($payload)];
    }

    public function updateAgent(array $payload): array
    {
        $id = $payload['id'] ?? '';
        if (!$id) {
            return ['ok' => false, 'error' => 'Agent id required'];
        }

        $agent = $this->repository->update($id, $payload);
        if (!$agent) {
            return ['ok' => false, 'error' => 'Agent not found'];
        }

        return ['ok' => true, 'data' => $agent];
    }

    public function deleteAgent(string $id): array
    {
        if (!$id) {
            return ['ok' => false, 'error' => 'Agent id required'];
        }

        $success = $this->repository->delete($id);
        if (!$success) {
            return ['ok' => false, 'error' => 'Agent not found'];
        }

        return ['ok' => true, 'data' => ['id' => $id]];
    }

    public function runAgent(array $payload): array
    {
        $id = $payload['id'] ?? '';
        if (!$id) {
            return ['ok' => false, 'error' => 'Agent id required'];
        }

        $agent = $this->repository->run($id, $payload['task'] ?? null);
        if (!$agent) {
            return ['ok' => false, 'error' => 'Agent not found'];
        }

        return ['ok' => true, 'data' => $agent];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listAgents(),
            'get' => $this->getAgent($params['id'] ?? ''),
            'create' => $this->createAgent($params),
            'update' => $this->updateAgent($params),
            'delete' => $this->deleteAgent($params['id'] ?? ''),
            'run' => $this->runAgent($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}