<?php
namespace AIStudio\Modules\Calendar;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private array $events = [];

    public function __construct(?ServiceContainer $c = null)
    {
        $this->events = [
            ['id' => 1, 'title' => 'Sprint review', 'date' => '2026-07-26'],
            ['id' => 2, 'title' => 'Release planning', 'date' => '2026-07-27']
        ];
    }

    public function findAll(): array
    {
        return $this->events;
    }

    public function create(array $payload): array
    {
        $event = [
            'id' => $payload['id'] ?? (count($this->events) + 1),
            'title' => $payload['title'] ?? 'New event',
            'date' => $payload['date'] ?? date('Y-m-d')
        ];
        $this->events[] = $event;
        return $event;
    }
}
