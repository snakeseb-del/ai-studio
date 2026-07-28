<?php
namespace AIStudio\Modules\ModelManager;

use AIStudio\Services\ServiceContainer;

class Controller
{
    private Service $service;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->service = new Service($c);
    }

    public function index(): string
    {
        $data = $this->service->getViewData();
        ob_start();
        extract($data);
        include __DIR__ . '/Views/model-manager.php';
        return ob_get_clean();
    }

    public function adminList(): string
    {
        return '<h1>Model Manager Admin</h1>';
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}
