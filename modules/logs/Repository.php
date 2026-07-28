<?php
namespace AIStudio\Modules\Logs;

class Repository
{
    private array $entries = [];

    public function __construct()
    {
        $this->entries = [
            ['id' => 'log-1', 'level' => 'info', 'message' => 'Boot completed'],
            ['id' => 'log-2', 'level' => 'warning', 'message' => 'Cache warmup pending']
        ];
    }

    public function findAll(): array { return $this->entries; }

    public function findById(string $id): ?array
    {
        foreach ($this->entries as $entry) {
            if (($entry['id'] ?? null) === $id) {
                return $entry;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $entry = [
            'id' => $payload['id'] ?? 'log-' . substr(md5((string) microtime(true)), 0, 8),
            'level' => $payload['level'] ?? 'info',
            'message' => $payload['message'] ?? 'New log entry'
        ];
        $this->entries[] = $entry;
        return $entry;
    }
}