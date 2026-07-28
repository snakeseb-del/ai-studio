<?php
namespace AIStudio\Modules\Shop;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from Shop';
    }

    public function adminList(): string
    {
        return 'Admin list for Shop';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'Shop', 'params' => $params];
    }
}
