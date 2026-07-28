<?php
namespace AIStudio\Modules\TempGenTestExample;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from TempGenTest_example';
    }

    public function adminList(): string
    {
        return 'Admin list for TempGenTest_example';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'TempGenTest_example', 'params' => $params];
    }
}
