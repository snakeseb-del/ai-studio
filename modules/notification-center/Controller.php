<?php
namespace AIStudio\Modules\NotificationCenter;

use AIStudio\Services\ServiceContainer;

class Controller
{
    private Service $service;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->service = new Service($c ?? new ServiceContainer());
    }

    public function index(): string
    {
        $data = ['notifications' => $this->service->listNotifications()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/notification-center.php';
        return ob_get_clean();
    }

    public function adminList(): string { return '<h1>Notification Center Admin</h1>'; }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}