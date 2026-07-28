<?php
namespace AIStudio\Services\AI\Providers;

use AIStudio\Services\AI\Contracts\AIProviderInterface;
use AIStudio\Services\AI\Http\HttpClient;
use AIStudio\Services\AI\Providers\ChatMessageSanitizerTrait;

class MistralProvider implements AIProviderInterface
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getName(): string
    {
        return 'mistral';
    }

    private function normalizeModel(string $model): string
    {
        $aliasMap = [
            'mistral-medium' => 'mistral-medium-latest',
            'mistral-medium-3.5' => 'mistral-medium-latest',
            'mistral-medium-3' => 'mistral-medium-latest',
            'mistral/standard-v1' => 'mistral-medium-latest',
            'mistral/standard-v1.1' => 'mistral-medium-latest',
            'mistral/instruct-v1' => 'mistral-instruct-v1',
            // legacy/alias names for large models
            'mistral-large' => 'mistral-large-latest',
            'mistral-large-v1' => 'mistral-large-latest',
            'mistral-large-v1.0' => 'mistral-large-latest',
            'mistral/large-v1' => 'mistral-large-latest',
        ];

        $key = strtolower(trim((string)$model));
        return $aliasMap[$key] ?? $model;
    }

    use ChatMessageSanitizerTrait;

    public function supportsStreaming(): bool
    {
        return false;
    }

    public function generate(array $request): array
    {
        // allow overriding API key per-request via request param or metadata
        $apiKey = $request['provider_api_key'] ?? $request['metadata']['provider_api_key'] ?? $this->config['api_key'] ?? null;
        $endpoint = $this->config['endpoint'] ?? 'https://api.mistral.ai/v1/chat/completions';
        $model = $request['model'] ?? $this->config['model'] ?? null;
        $timeout = (int)($this->config['timeout'] ?? 120);

        if (!$apiKey) {
            return ['ok' => false, 'error' => 'Mistral API key is missing'];
        }

        if (!$model) {
            return ['ok' => false, 'error' => 'Mistral model is missing'];
        }

        $model = $this->normalizeModel((string)$model);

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
            $status = $response['status'] ?? 0;
            $errorMessage = $response['error'] ?? 'HTTP request failed';
            $errorDetail = null;
            if (!empty($response['body'])) {
                $bodyJson = json_decode($response['body'], true);
                if (is_array($bodyJson) && isset($bodyJson['detail'])) {
                    $errorDetail = $bodyJson['detail'];
                }
                $errorMessage .= ' - ' . $response['body'];
            }
            if ($status === 401) {
                $errorMessage = 'Mistral authentication failed: ' . ($errorDetail ?? 'invalid or unauthorized API key') . '.';
            }
            return ['ok' => false, 'error' => $errorMessage, 'status' => $status, 'body' => $response['body']];
        }

        $data = $response['response'];
        if (!is_array($data)) {
            return ['ok' => false, 'error' => 'Invalid response from Mistral'];
        }

        if (isset($data['error'])) {
            return ['ok' => false, 'error' => $data['error']['message'] ?? json_encode($data['error']), 'status' => $response['status'], 'body' => $response['body']];
        }

        $choices = $data['choices'] ?? [];
        if (!isset($choices[0]['message']['content'])) {
            return ['ok' => false, 'error' => 'No content returned by Mistral', 'status' => $response['status'], 'body' => $response['body']];
        }

        return [
            'ok' => true,
            'text' => $choices[0]['message']['content'],
            'meta' => $data,
            'tokens' => $data['usage'] ?? null,
            'cost' => null,
        ];
    }

    public function stream(array $request): iterable
    {
        yield ['ok' => false, 'error' => 'Mistral streaming not implemented'];
    }
}
