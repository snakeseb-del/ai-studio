<?php
namespace AIStudio\Modules\MemoryManager;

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
        $data = ['memories' => []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/memory-manager.php';
        return ob_get_clean();
    }

    public function adminList(): string
    {
        return '<h1>Memory Admin</h1>';
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}
