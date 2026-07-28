<?php
namespace AIStudio\Modules\Context;

class Repository
{
    private array $snapshots = [];

    public function __construct()
    {
        $this->snapshots = [
            ['id' => 'ctx-session', 'label' => 'Current Session', 'summary' => 'Active workspace loaded'],
            ['id' => 'ctx-runtime', 'label' => 'Runtime', 'summary' => 'Services initialized']
        ];
    }

    public function findAll(): array
    {
        return $this->snapshots;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->snapshots as $snapshot) {
            if (($snapshot['id'] ?? null) === $id) {
                return $snapshot;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $snapshot = [
            'id' => $payload['id'] ?? 'ctx-' . substr(md5((string) microtime(true)), 0, 8),
            'label' => $payload['label'] ?? 'New Snapshot',
            'summary' => $payload['summary'] ?? 'Created from module'
        ];
        $this->snapshots[] = $snapshot;
        return $snapshot;
    }
}