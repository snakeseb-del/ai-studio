<?php
namespace AIStudio\Services\AI\Providers;

use AIStudio\Services\AI\Contracts\AIProviderInterface;
use AIStudio\Services\AI\Http\HttpClient;
use AIStudio\Services\AI\Providers\ChatMessageSanitizerTrait;

class AnthropicProvider implements AIProviderInterface
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getName(): string
    {
        return 'anthropic';
    }

    use ChatMessageSanitizerTrait;

    public function supportsStreaming(): bool
    {
        return false;
    }

    public function generate(array $request): array
    {
        $apiKey = $this->config['api_key'] ?? null;
        $endpoint = $this->config['endpoint'] ?? 'https://api.anthropic.com/v1/chat/completions';
        $model = $request['model'] ?? $this->config['model'] ?? null;
        $timeout = (int)($this->config['timeout'] ?? 120);

        if (!$apiKey) {
            return ['ok' => false, 'error' => 'Anthropic API key is missing'];
        }

        if (!$model) {
            return ['ok' => false, 'error' => 'Anthropic model is missing'];
        }

        $conversation = $request['messages'] ?? [];
        $payload = [
            'model' => $model,
            'messages' => $this->sanitizeChatMessages($conversation),
        ];

        $headers = [
            'Authorization' => 'Bearer ' . $apiKey,
        ];

        $response = HttpClient::postJson($endpoint, $payload, $headers, $timeout);
        if (!$response['ok']) {
            return ['ok' => false, 'error' => $response['error'] ?? 'HTTP request failed', 'status' => $response['status'], 'body' => $response['body']];
        }

        $data = $response['response'];
        if (!is_array($data)) {
            return ['ok' => false, 'error' => 'Invalid response from Anthropic'];
        }

        if (isset($data['error'])) {
            return ['ok' => false, 'error' => $data['error']['message'] ?? json_encode($data['error']), 'status' => $response['status'], 'body' => $response['body']];
        }

        $choices = $data['choices'] ?? [];
        if (!isset($choices[0]['message']['content']) && !isset($data['completion'])) {
            return ['ok' => false, 'error' => 'No content returned by Anthropic', 'status' => $response['status'], 'body' => $response['body']];
        }

        $text = $choices[0]['message']['content'] ?? $data['completion'] ?? '';

        return [
            'ok' => true,
            'text' => $text,
            'meta' => $data,
            'tokens' => $data['usage'] ?? null,
            'cost' => null,
        ];
    }

    public function stream(array $request): iterable
    {
        yield ['ok' => false, 'error' => 'Anthropic streaming not implemented'];
    }
}
