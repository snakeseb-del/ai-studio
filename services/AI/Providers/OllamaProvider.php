<?php
namespace AIStudio\Services\AI\Providers;

use AIStudio\Services\AI\Contracts\AIProviderInterface;
use AIStudio\Services\AI\Http\HttpClient;
use AIStudio\Services\AI\Providers\ChatMessageSanitizerTrait;

class OllamaProvider implements AIProviderInterface
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getName(): string
    {
        return 'ollama';
    }

    use ChatMessageSanitizerTrait;

    public function supportsStreaming(): bool
    {
        return false;
    }

    public function generate(array $request): array
    {
        $host = rtrim($this->config['host'] ?? 'http://127.0.0.1:11434', '/');
        $model = $request['model'] ?? $this->config['model'] ?? null;
        $timeout = (int)($this->config['timeout'] ?? 120);

        if (!$model) {
            return ['ok' => false, 'error' => 'Ollama model is missing'];
        }

        $status = HttpClient::getJson($host . '/v1/models', [], 10);
        if (!$status['ok']) {
            if ($this->attemptServe()) {
                sleep(1);
                $status = HttpClient::getJson($host . '/v1/models', [], 10);
            }
        }

        if (!$status['ok']) {
            return ['ok' => false, 'error' => 'Ollama is unavailable: ' . ($status['error'] ?? 'unknown')];
        }

        $models = $this->normalizeModelList($status['response'] ?? []);
        $found = false;
        foreach ($models as $modelInfo) {
            if (($modelInfo['name'] ?? '') === $model) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            $localModels = $this->getLocalOllamaModels();
            if (in_array($model, $localModels, true)) {
                $found = true;
            }
        }

        if (!$found) {
            if ($this->attemptPullModel($model)) {
                $status = HttpClient::getJson($host . '/v1/models', [], 10);
                $models = $this->normalizeModelList($status['response'] ?? []);
                foreach ($models as $modelInfo) {
                    if (($modelInfo['name'] ?? '') === $model) {
                        $found = true;
                        break;
                    }
                }
            }
        }

        if (!$found) {
            return ['ok' => false, 'error' => 'Ollama model not found: ' . $model, 'available_models' => array_map(fn($m) => $m['name'] ?? null, $models)];
        }

        $conversation = $request['messages'] ?? [];
        $payload = [
            'model' => $model,
            'messages' => $this->sanitizeChatMessages($conversation),
        ];

        $response = HttpClient::postJson($host . '/v1/chat/completions', $payload, [], $timeout);
        if (!$response['ok']) {
            return ['ok' => false, 'error' => $response['error'] ?? 'HTTP request failed', 'status' => $response['status'], 'body' => $response['body']];
        }

        $data = $response['response'];
        if (!is_array($data)) {
            return ['ok' => false, 'error' => 'Invalid response from Ollama'];
        }

        if (isset($data['error'])) {
            return ['ok' => false, 'error' => $data['error']['message'] ?? json_encode($data['error']), 'status' => $response['status'], 'body' => $response['body']];
        }

        $choices = $data['choices'] ?? [];
        if (!isset($choices[0]['message']['content'])) {
            return ['ok' => false, 'error' => 'No content returned by Ollama', 'status' => $response['status'], 'body' => $response['body']];
        }

        return [
            'ok' => true,
            'text' => $choices[0]['message']['content'],
            'meta' => $data,
            'tokens' => $data['usage'] ?? null,
            'cost' => null,
        ];
    }

    private function normalizeModelList(array $response): array
    {
        if (isset($response['data']) && is_array($response['data'])) {
            $response = $response['data'];
        }

        $models = [];
        foreach ($response as $item) {
            if (!is_array($item)) {
                continue;
            }
            if (isset($item['name'])) {
                $models[] = $item;
            } elseif (isset($item['id'])) {
                $models[] = ['name' => $item['id']] + $item;
            }
        }
        return $models;
    }

    private function getLocalOllamaModels(): array
    {
        if (!function_exists('proc_open')) {
            return [];
        }

        $cmd = 'ollama list';
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = @proc_open($cmd, $descriptors, $pipes);
        if (!is_resource($process)) {
            return [];
        }

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[0]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);
        if ($exitCode !== 0) {
            return [];
        }

        $lines = preg_split('/\r?\n/', trim($stdout));
        $models = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || preg_match('/^(NAME|MODEL|DESCRIPTION|TYPE|SIZE|STATUS)$/i', $line) || preg_match('/^-+$/', $line)) {
                continue;
            }
            $parts = preg_split('/\s+/', $line);
            if ($parts === false || count($parts) === 0) {
                continue;
            }
            $modelName = $parts[0];
            if ($modelName !== '' && $modelName !== 'Available' && $modelName !== 'Installed') {
                $models[] = $modelName;
            }
        }

        return array_values(array_unique($models));
    }

    public function stream(array $request): iterable
    {
        yield ['ok' => false, 'error' => 'Ollama streaming not implemented'];
    }

    private function attemptServe(): bool
    {
        $host = $this->config['host'] ?? 'http://127.0.0.1:11434';
        if (!function_exists('proc_open')) {
            return false;
        }

        $port = parse_url($host, PHP_URL_PORT) ?: 11434;
        $cmd = sprintf('ollama serve --port %s', escapeshellarg($port));
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['file', 'php://temp', 'w'],
            2 => ['file', 'php://temp', 'w'],
        ];

        $process = @proc_open($cmd, $descriptors, $pipes);
        if (!is_resource($process)) {
            return false;
        }

        $status = proc_get_status($process);
        if (!$status['running']) {
            proc_close($process);
            return false;
        }

        return true;
    }

    private function attemptPullModel(string $model): bool
    {
        if (!function_exists('proc_open')) {
            return false;
        }

        $cmd = sprintf('ollama pull %s', escapeshellarg($model));
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['file', 'php://temp', 'w'],
            2 => ['file', 'php://temp', 'w'],
        ];

        $process = @proc_open($cmd, $descriptors, $pipes);
        if (!is_resource($process)) {
            return false;
        }

        $status = proc_get_status($process);
        if (!$status['running']) {
            $exitCode = proc_close($process);
            return $exitCode === 0;
        }

        // let the pull command run to completion
        $exitCode = proc_close($process);
        return $exitCode === 0;
    }
}
