<?php
namespace AIStudio\Modules\PromptBuilder;

use AIStudio\Services\ServiceContainer;
use AIStudio\Modules\PromptBuilder\Api;

class Service
{
    private Api $api;

    public function __construct(ServiceContainer $c)
    {
        try {
            $this->api = new Api(
                $c->get('prompt-builder.service'),
                $c->get('prompt-builder.templates')
            );
        } catch (\Throwable $e) {
            $this->api = null;
        }
    }

    public function getViewData(): array
    {
        return [
            'prompts' => [],
            'templates' => [],
            'categories' => ['general', 'system', 'chat', 'code', 'analysis', 'creative']
        ];
    }

    public function handleApiAction(string $action, array $params): array
    {
        if (!$this->api) {
            return ['ok' => false, 'error' => 'API not initialized'];
        }

        return $this->api->handleAction($action, $params);
    }
}
