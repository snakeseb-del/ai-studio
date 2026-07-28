<?php
namespace AIStudio\Modules\Blog;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from Blog';
    }

    public function adminList(): string
    {
        return 'Admin list for Blog';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'Blog', 'params' => $params];
    }
}
