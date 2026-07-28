<?php
namespace AIStudio\Modules\ApiExplorer;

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
        $data = ['endpoints' => $this->service->listEndpoints()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/api-explorer.php';
        return ob_get_clean();
    }

    public function adminList(): string
    {
        return '<h1>API Explorer Admin</h1>';
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}