<?php
namespace AIStudio\Modules\ModelManager;

class Api
{
    private Service $service;

    public function __construct(?Service $service = null)
    {
        $this->service = $service ?? new Service();
    }

    public function handleAction(string $action, array $params = []): array
    {
        return $this->service->handleApiAction($action, $params);
    }
}
