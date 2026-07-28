<?php
namespace AIStudio\Modules\WorkflowBuilder;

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
        $data = ['workflows' => $this->service->listWorkflows()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/workflow-builder.php';
        return ob_get_clean();
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}