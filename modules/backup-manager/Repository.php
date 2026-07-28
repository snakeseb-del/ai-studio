<?php
namespace AIStudio\Modules\BackupManager;

class Repository
{
    private array $backups = [];

    public function __construct()
    {
        $this->backups = [
            ['id' => 'backup-daily', 'name' => 'Daily Backup', 'status' => 'completed'],
            ['id' => 'backup-weekly', 'name' => 'Weekly Backup', 'status' => 'pending']
        ];
    }

    public function findAll(): array
    {
        return $this->backups;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->backups as $backup) {
            if (($backup['id'] ?? null) === $id) {
                return $backup;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $backup = [
            'id' => $payload['id'] ?? 'backup-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'New Backup',
            'status' => $payload['status'] ?? 'pending'
        ];
        $this->backups[] = $backup;
        return $backup;
    }
}