<?php
namespace AIStudio\Modules\Monitoring;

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
        $data = ['metrics' => $this->service->listMetrics()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/monitoring.php';
        return ob_get_clean();
    }

    public function adminList(): string { return '<h1>Monitoring Admin</h1>'; }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}