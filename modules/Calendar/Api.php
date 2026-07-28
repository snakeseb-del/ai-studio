<?php
namespace AIStudio\Modules\Calendar;

class Api
{
    private Service $service;

    public function __construct(?Service $service = null)
    {
        $this->service = $service ?? new Service(new \AIStudio\Services\ServiceContainer());
    }

    public function handleAction(string $action, array $params): array
    {
        return match($action) {
            'list' => ['ok' => true, 'data' => $this->service->listEvents()],
            'create' => ['ok' => true, 'data' => $this->service->createEvent($params)],
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}
