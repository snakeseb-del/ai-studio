<?php
namespace AIStudio\Modules\AgentManager;

class Repository
{
    private array $agents = [];
    private string $file;

    public function __construct()
    {
        $storageDir = __DIR__ . '/../../storage/agent-manager';
        if (!is_dir($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $this->file = $storageDir . DIRECTORY_SEPARATOR . 'agents.json';

        if (!file_exists($this->file)) {
            $default = [
                ['id' => 'agent-research', 'name' => 'Research Agent', 'status' => 'idle', 'workflow' => 'research'],
                ['id' => 'agent-code', 'name' => 'Code Agent', 'status' => 'running', 'workflow' => 'development'],
            ];
            file_put_contents($this->file, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        $content = @file_get_contents($this->file);
        $this->agents = $content ? json_decode($content, true) ?? [] : [];
    }

    private function persist(): bool
    {
        return file_put_contents($this->file, json_encode($this->agents, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
    }

    public function findAll(): array
    {
        return $this->agents;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->agents as $agent) {
            if (($agent['id'] ?? null) === $id) {
                return $agent;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $agent = [
            'id' => $payload['id'] ?? 'agent-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'New Agent',
            'status' => $payload['status'] ?? 'idle',
            'workflow' => $payload['workflow'] ?? '',
            'history' => [],
            'last_run' => '',
            'last_run_at' => ''
        ];
        $this->agents[] = $agent;
        $this->persist();
        return $agent;
    }

    public function update(string $id, array $payload): ?array
    {
        foreach ($this->agents as $index => $agent) {
            if (($agent['id'] ?? null) === $id) {
                $this->agents[$index] = array_merge($agent, [
                    'name' => $payload['name'] ?? $agent['name'],
                    'status' => $payload['status'] ?? $agent['status'],
                    'workflow' => $payload['workflow'] ?? ($agent['workflow'] ?? ''),
                ]);
                $this->persist();
                return $this->agents[$index];
            }
        }
        return null;
    }

    public function run(string $id, ?string $task = null): ?array
    {
        foreach ($this->agents as $index => $agent) {
            if (($agent['id'] ?? null) === $id) {
                $timestamp = date('c');
                $workflow = $agent['workflow'] ?? 'default';
                $taskMessage = $task ?: "Execute workflow '{$workflow}'";
                $result = "Task completed for {$agent['name']} (workflow={$workflow}).";

                $history = $agent['history'] ?? [];
                $history[] = [
                    'timestamp' => $timestamp,
                    'task' => $taskMessage,
                    'result' => $result,
                    'status' => 'completed'
                ];

                $this->agents[$index] = array_merge($agent, [
                    'status' => 'idle',
                    'last_run' => $result,
                    'last_run_at' => $timestamp,
                    'history' => $history,
                ]);
                $this->persist();
                return $this->agents[$index];
            }
        }
        return null;
    }

    public function delete(string $id): bool
    {
        foreach ($this->agents as $index => $agent) {
            if (($agent['id'] ?? null) === $id) {
                array_splice($this->agents, $index, 1);
                return $this->persist();
            }
        }
        return false;
    }
}