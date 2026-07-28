<?php
namespace AIStudio\Modules\Context;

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
        $data = ['snapshots' => $this->service->listSnapshots()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/context.php';
        return ob_get_clean();
    }

    public function adminList(): string
    {
        return '<h1>Context Admin</h1>';
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}