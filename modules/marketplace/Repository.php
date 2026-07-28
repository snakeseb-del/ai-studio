<?php
namespace AIStudio\Modules\Marketplace;

class Repository
{
    private array $items = [];

    public function __construct()
    {
        $this->items = [
            ['id' => 'pkg-terminal', 'name' => 'Terminal Pro', 'category' => 'productivity', 'price' => 0],
            ['id' => 'pkg-analytics', 'name' => 'Insights Pack', 'category' => 'analytics', 'price' => 12]
        ];
    }

    public function findAll(): array
    {
        return $this->items;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->items as $item) {
            if (($item['id'] ?? null) === $id) {
                return $item;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $item = [
            'id' => $payload['id'] ?? 'pkg-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'New Item',
            'category' => $payload['category'] ?? 'general',
            'price' => $payload['price'] ?? 0
        ];
        $this->items[] = $item;
        return $item;
    }
}