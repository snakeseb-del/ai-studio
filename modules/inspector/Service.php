<?php
namespace AIStudio\Modules\Inspector;

use AIStudio\Services\ServiceContainer;

class Service
{
    private ServiceContainer $container;
    private Repository $repository;

    public function __construct(ServiceContainer $container)
    {
        $this->container = $container;
        $this->repository = new Repository($container);
    }

    public function getInitialData(): array
    {
        // Prepare minimal, framework-agnostic data for the inspector UI
        return [
            'version' => '0.1.0',
            'features' => [
                'overlay' => true,
                'selection' => true,
                'panel' => true,
            ],
            'preferences' => $this->repository->loadPreferences(),
        ];
    }
}
