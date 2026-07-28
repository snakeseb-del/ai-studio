<?php
namespace AIStudio\Modules\NotificationCenter;

class Repository
{
    private array $notifications = [];

    public function __construct()
    {
        $this->notifications = [
            ['id' => 'notif-1', 'title' => 'Build completed', 'read' => false],
            ['id' => 'notif-2', 'title' => 'New message', 'read' => true]
        ];
    }

    public function findAll(): array { return $this->notifications; }
    public function findById(string $id): ?array
    {
        foreach ($this->notifications as $notification) {
            if (($notification['id'] ?? null) === $id) {
                return $notification;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $notification = [
            'id' => $payload['id'] ?? 'notif-' . substr(md5((string) microtime(true)), 0, 8),
            'title' => $payload['title'] ?? 'New notification',
            'read' => $payload['read'] ?? false
        ];
        $this->notifications[] = $notification;
        return $notification;
    }
}