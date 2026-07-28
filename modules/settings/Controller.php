<?php
namespace AIStudio\Modules\Settings;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from settings';
    }

    public function adminList(): string
    {
        return 'Admin list for settings';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'settings', 'params' => $params];
    }
}
