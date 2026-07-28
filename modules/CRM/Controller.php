<?php
namespace AIStudio\Modules\CRM;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from CRM';
    }

    public function adminList(): string
    {
        return 'Admin list for CRM';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'CRM', 'params' => $params];
    }
}
