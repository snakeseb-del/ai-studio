<?php
namespace AIStudio\Modules\Calendar;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from Calendar';
    }

    public function adminList(): string
    {
        return 'Admin list for Calendar';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => 'Calendar', 'params' => $params];
    }
}
