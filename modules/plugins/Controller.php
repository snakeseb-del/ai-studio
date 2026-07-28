<?php
namespace AIStudio\Modules\Plugins;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from plugins';
    }

    public function adminList(): string
    {
        return 'Admin list for plugins';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'plugins', 'params' => $params];
    }
}
