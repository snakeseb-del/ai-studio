<?php
namespace AIStudio\Modules\MemoryManager;

use AIStudio\Modules\MemoryManager\Services\MemoryService;

class Api
{
    public function __construct(private MemoryService $service) {}

    public function handleAction(string $action, array $params): array
    {
        return match($action) {
            'create' => $this->create($params),
            'get' => $this->get($params),
            'list' => $this->list($params),
            'delete' => $this->delete($params),
            'clear' => $this->clear($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }

    private function create(array $p): array {
        $type = $p['type'] ?? 'context';
        $key = $p['key'] ?? uniqid('key_');
        $value = $p['value'] ?? '';
        $ttl = (int)($p['ttl'] ?? 0);
        return $this->service->createMemory($type, $key, $value, $ttl ?: null);
    }

    private function get(array $p): array {
        $key = $p['key'] ?? null;
        return $key ? $this->service->getMemory($key) : ['ok' => false, 'error' => 'key required'];
    }

    private function list(array $p): array {
        $type = $p['type'] ?? 'context';
        return $this->service->listByType($type);
    }

    private function delete(array $p): array {
        $key = $p['key'] ?? null;
        return $key ? $this->service->deleteMemory($key) : ['ok' => false, 'error' => 'key required'];
    }

    private function clear(array $p): array {
        $type = $p['type'] ?? 'context';
        return $this->service->clearMemories($type);
    }
}
