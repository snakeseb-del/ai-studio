<?php
namespace AIStudio\Modules\PluginManager;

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
        $data = ['plugins' => $this->service->listPlugins()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/plugin-manager.php';
        return ob_get_clean();
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}