<?php
namespace AIStudio\Modules\ModelManager;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private array $models = [];

    public function __construct(?ServiceContainer $c = null)
    {
        $this->models = [
            [
                'id' => 'model-gpt4',
                'name' => 'gpt-4',
                'provider' => 'openai',
                'meta' => ['max_tokens' => 2048],
                'created_at' => date('c')
            ],
            [
                'id' => 'model-claude',
                'name' => 'claude-3-5-sonnet',
                'provider' => 'anthropic',
                'meta' => ['max_tokens' => 4096],
                'created_at' => date('c')
            ]
        ];
    }

    public function findAll(): array
    {
        return $this->models;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->models as $model) {
            if (($model['id'] ?? null) === $id) {
                return $model;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $model = [
            'id' => $payload['id'] ?? 'model-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'unnamed-model',
            'provider' => $payload['provider'] ?? 'unknown',
            'meta' => $payload['meta'] ?? [],
            'created_at' => date('c')
        ];
        $this->models[] = $model;
        return $model;
    }
}
