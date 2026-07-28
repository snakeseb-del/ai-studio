<?php
namespace AIStudio\Modules\Forum;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from Forum';
    }

    public function adminList(): string
    {
        return 'Admin list for Forum';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'Forum', 'params' => $params];
    }
}
