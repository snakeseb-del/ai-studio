<?php
namespace AIStudio\Modules\FileExplorer;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);
        $data = $service->getViewData();

        ob_start();
        include __DIR__ . '/Views/index.php';
        return ob_get_clean();
    }

    public function apiAction(array $params = []): array
    {
        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);
        $action = $params['action'] ?? '';
        return $service->handleApiAction($action, $params);
    }
}
