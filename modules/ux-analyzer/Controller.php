<?php
namespace AIStudio\Modules\UxAnalyzer;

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
        $data = ['insights' => $this->service->listInsights()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/ux-analyzer.php';
        return ob_get_clean();
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}