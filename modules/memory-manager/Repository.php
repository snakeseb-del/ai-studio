<?php
namespace AIStudio\Modules\MemoryManager;

class Repository
{
    private string $file;

    public function __construct()
    {
        $dir = __DIR__ . '/../../storage/memory-manager';
        @mkdir($dir, 0755, true);
        $this->file = $dir . '/memory.json';
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([]));
        }
    }

    public function save(array $memory): void
    {
        $data = json_decode(file_get_contents($this->file), true) ?? [];
        $data[$memory['key']] = $memory;
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function get(string $key): ?array
    {
        $data = json_decode(file_get_contents($this->file), true) ?? [];
        return $data[$key] ?? null;
    }

    public function findByType(string $type): array
    {
        $data = json_decode(file_get_contents($this->file), true) ?? [];
        return array_filter($data, fn($m) => ($m['type'] ?? '') === $type);
    }

    public function delete(string $key): void
    {
        $data = json_decode(file_get_contents($this->file), true) ?? [];
        unset($data[$key]);
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function clearByType(string $type): void
    {
        $data = json_decode(file_get_contents($this->file), true) ?? [];
        $data = array_filter($data, fn($m) => ($m['type'] ?? '') !== $type);
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }
}
