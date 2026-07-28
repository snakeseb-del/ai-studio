<?php
namespace AIStudio\Modules\TestModule;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from TestModule';
    }

    public function adminList(): string
    {
        return 'Admin list for TestModule';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'TestModule', 'params' => $params];
    }
}
