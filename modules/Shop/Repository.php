<?php
namespace AIStudio\Modules\Shop;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private array $products = [];

    public function __construct(?ServiceContainer $c = null)
    {
        $this->products = [
            ['id' => 1, 'name' => 'Starter kit', 'price' => 19.99],
            ['id' => 2, 'name' => 'Pro kit', 'price' => 49.99]
        ];
    }

    public function findAll(): array { return $this->products; }
    public function create(array $payload): array
    {
        $product = ['id' => $payload['id'] ?? (count($this->products) + 1), 'name' => $payload['name'] ?? 'New product', 'price' => $payload['price'] ?? 0];
        $this->products[] = $product;
        return $product;
    }
}
