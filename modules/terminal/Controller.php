<?php
namespace AIStudio\Modules\Terminal;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);
        $data = $service->getViewData();

        ob_start();
        include __DIR__ . '/Views/terminal.php';
        return ob_get_clean();
    }

    public function adminList(): string
    {
        return 'Admin list for terminal';
    }

    public function apiGet(array $params = []): array
    {
        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);
        $params = array_merge($params, $_REQUEST ?? []);
        $action = $params['action'] ?? '';
        return $service->handleApiAction($action, $params);
    }
}
