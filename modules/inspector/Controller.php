<?php
namespace AIStudio\Modules\Inspector;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $service = new Service($container);
        $data = $service->getInitialData();

        ob_start();
        include __DIR__ . '/Views/inspector.php';
        return ob_get_clean();
    }
}
 
