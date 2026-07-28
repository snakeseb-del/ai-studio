<?php
namespace AIStudio\Modules\Settings;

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
            'list' => ['ok' => true, 'data' => $this->service->listSettings()],
            'create' => ['ok' => true, 'data' => $this->service->createSetting($params)],
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}
