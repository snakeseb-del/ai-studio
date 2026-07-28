<?php
namespace AIStudio\Modules\MemoryManager\Services;

use AIStudio\Services\Logger;
use AIStudio\Modules\MemoryManager\Repository;

class MemoryService
{
    public function __construct(
        private Repository $repo,
        private ?Logger $logger = null
    ) {}

    public function createMemory(string $type, string $key, mixed $value, ?int $ttl = null): array
    {
        try {
            $memory = [
                'id' => uniqid('mem_'),
                'type' => $type,
                'key' => $key,
                'value' => $value,
                'ttl' => $ttl,
                'created_at' => time(),
                'accessed_at' => time()
            ];

            $this->repo->save($memory);
            $this->logger?->info("Memory created: {$memory['id']}");
            return ['ok' => true, 'data' => $memory];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function getMemory(string $key): array
    {
        try {
            $memory = $this->repo->get($key);
            if (!$memory) {
                return ['ok' => false, 'error' => 'Memory not found'];
            }

            if ($memory['ttl'] && (time() - $memory['created_at']) > $memory['ttl']) {
                $this->repo->delete($key);
                return ['ok' => false, 'error' => 'Memory expired'];
            }

            $memory['accessed_at'] = time();
            $this->repo->save($memory);

            return ['ok' => true, 'data' => $memory];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function listByType(string $type): array
    {
        try {
            return ['ok' => true, 'data' => $this->repo->findByType($type)];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function deleteMemory(string $key): array
    {
        try {
            $this->repo->delete($key);
            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function clearMemories(string $type): array
    {
        try {
            $this->repo->clearByType($type);
            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
