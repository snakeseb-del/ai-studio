<?php
namespace AIStudio\Modules\Marketplace;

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
        $data = ['items' => $this->service->listItems()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/marketplace.php';
        return ob_get_clean();
    }

    public function apiGet(array $params = []): array
    {
        return $this->service->handleApiAction($params['action'] ?? 'list', $params);
    }
}