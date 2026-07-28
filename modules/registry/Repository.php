<?php
namespace AIStudio\Modules\Registry;

class Repository
{
    private array $entries = [];

    public function __construct()
    {
        $this->entries = [
            ['id' => 'reg-1', 'name' => 'App version', 'value' => '1.0.0'],
            ['id' => 'reg-2', 'name' => 'Environment', 'value' => 'dev']
        ];
    }

    public function findAll(): array { return $this->entries; }
    public function create(array $payload): array
    {
        $entry = ['id' => $payload['id'] ?? 'reg-' . substr(md5((string) microtime(true)), 0, 8), 'name' => $payload['name'] ?? 'New entry', 'value' => $payload['value'] ?? ''];
        $this->entries[] = $entry;
        return $entry;
    }
}