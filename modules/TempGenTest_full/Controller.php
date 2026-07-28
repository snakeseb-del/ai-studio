<?php
namespace AIStudio\Modules\TempGenTestFull;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from TempGenTest_full';
    }

    public function adminList(): string
    {
        return 'Admin list for TempGenTest_full';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'TempGenTest_full', 'params' => $params];
    }
}
