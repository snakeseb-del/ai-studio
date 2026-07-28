<?php
namespace AIStudio\Modules\NotificationCenter;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function listNotifications(): array { return ['ok' => true, 'data' => $this->repository->findAll()]; }
    public function getNotification(string $id): array
    {
        $notification = $this->repository->findById($id);
        if (!$notification) {
            return ['ok' => false, 'error' => 'Notification not found'];
        }
        return ['ok' => true, 'data' => $notification];
    }
    public function createNotification(array $payload): array { return ['ok' => true, 'data' => $this->repository->create($payload)]; }

    public function handleApiAction(string $action, array $params): array
    {
        return match($action) {
            'list' => $this->listNotifications(),
            'get' => $this->getNotification($params['id'] ?? ''),
            'create' => $this->createNotification($params),
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}