<?php
namespace AIStudio\Modules\Forum;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private array $threads = [];

    public function __construct(?ServiceContainer $c = null)
    {
        $this->threads = [
            ['id' => 1, 'title' => 'Welcome', 'replies' => 1],
            ['id' => 2, 'title' => 'Roadmap', 'replies' => 3]
        ];
    }

    public function findAll(): array { return $this->threads; }
    public function create(array $payload): array
    {
        $thread = ['id' => $payload['id'] ?? (count($this->threads) + 1), 'title' => $payload['title'] ?? 'New thread', 'replies' => 0];
        $this->threads[] = $thread;
        return $thread;
    }
}
