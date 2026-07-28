<?php
namespace AIStudio\Modules\AiChat;

use AIStudio\Services\AI\AIConfig;
use AIStudio\Services\ServiceContainer;
use AIStudio\Modules\AiChat\Api;

class Service
{
    private Api $api;

    public function __construct(ServiceContainer $c)
    {
        try {
            $chatService = $c->has('ai-chat.service') ? $c->get('ai-chat.service') : null;
        } catch (\Throwable $e) {
            $chatService = null;
        }

        try {
            $providerService = $c->has('ai-chat.ai-provider-service') ? $c->get('ai-chat.ai-provider-service') : null;
        } catch (\Throwable $e) {
            $providerService = null;
        }

        $this->api = new Api($chatService, $providerService);
    }

    public function getViewData(): array
    {
        $aiConfig = AIConfig::load();
        $providers = [];
        foreach ($aiConfig['providers'] ?? [] as $providerName => $providerConfig) {
            $providers[$providerName] = ucfirst($providerName);
        }

        return [
            'conversations' => [],
            'current_conversation' => null,
            'models' => [
                'claude-3-5-sonnet' => 'Claude 3.5 Sonnet',
                'claude-3-opus' => 'Claude 3 Opus',
                'gpt-4' => 'GPT-4',
                'gpt-4-turbo' => 'GPT-4 Turbo',
                'gpt-3.5-turbo' => 'GPT-3.5 Turbo',
                'gemini-2.0-flash' => 'Gemini 2.0 Flash',
                'gemini-2.5-pro' => 'Gemini 2.5 Pro',
                'gemini-1.5-flash' => 'Gemini 1.5 Flash',
                'gemini-1.5-pro' => 'Gemini 1.5 Pro'
            ],
            'providers' => $providers,
            'default_provider' => $aiConfig['default_provider'] ?? array_key_first($providers) ?? 'ollama'
        ];
    }

    public function handleApiAction(string $action, array $params): array
    {
        return $this->api->handleAction($action, $params);
    }
}
