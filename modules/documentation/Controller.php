<?php
namespace AIStudio\Modules\Documentation;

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
        $data = ['docs' => $this->service->listDocs()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/documentation.php';
        return ob_get_clean();
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}