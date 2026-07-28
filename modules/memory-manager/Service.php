<?php
namespace AIStudio\Modules\MemoryManager;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Api $api;

    public function __construct(ServiceContainer $c)
    {
        try {
            $this->api = new Api($c->get('memory-manager.service'));
        } catch (\Throwable $e) {
            $this->api = null;
        }
    }

    public function handleApiAction(string $action, array $params): array
    {
        return $this->api?->handleAction($action, $params) ?? ['ok' => false, 'error' => 'Not initialized'];
    }
}
