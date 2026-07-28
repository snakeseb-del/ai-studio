<?php
namespace AIStudio\Modules\ApiExplorer;

class Repository
{
    private array $endpoints = [];

    public function __construct()
    {
        $this->endpoints = [
            ['id' => 'endpoint-health', 'name' => 'Health', 'method' => 'GET', 'path' => '/api/health'],
            ['id' => 'endpoint-status', 'name' => 'Status', 'method' => 'GET', 'path' => '/api/status']
        ];
    }

    public function findAll(): array
    {
        return $this->endpoints;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->endpoints as $endpoint) {
            if (($endpoint['id'] ?? null) === $id) {
                return $endpoint;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $endpoint = [
            'id' => $payload['id'] ?? 'endpoint-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'New Endpoint',
            'method' => $payload['method'] ?? 'GET',
            'path' => $payload['path'] ?? '/api/new'
        ];
        $this->endpoints[] = $endpoint;
        return $endpoint;
    }
}