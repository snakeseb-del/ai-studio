<?php
namespace AIStudio\Modules\Dashboard;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);
        $dashboard = $service->getDashboardData();

        ob_start();
        include __DIR__ . '/Views/dashboard.php';
        return ob_get_clean();
    }
}
