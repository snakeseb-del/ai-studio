<?php
namespace AIStudio\Modules\WorkflowBuilder;

class Repository
{
    private array $workflows = [];

    public function __construct()
    {
        $this->workflows = [
            ['id' => 'wf-default', 'name' => 'Default Review', 'steps' => ['inspect', 'summarize']],
            ['id' => 'wf-release', 'name' => 'Release Checklist', 'steps' => ['test', 'ship']]
        ];
    }

    public function findAll(): array
    {
        return $this->workflows;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->workflows as $workflow) {
            if (($workflow['id'] ?? null) === $id) {
                return $workflow;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $workflow = [
            'id' => $payload['id'] ?? 'wf-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'Untitled Workflow',
            'steps' => $payload['steps'] ?? []
        ];
        $this->workflows[] = $workflow;
        return $workflow;
    }
}