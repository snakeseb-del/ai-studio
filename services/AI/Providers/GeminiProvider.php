<?php
namespace AIStudio\Services\AI\Providers;

use AIStudio\Services\AI\Contracts\AIProviderInterface;
use AIStudio\Services\AI\Http\HttpClient;
use AIStudio\Services\AI\Providers\ChatMessageSanitizerTrait;

class GeminiProvider implements AIProviderInterface
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function getName(): string
    {
        return 'gemini';
    }

    private function normalizeModel(string $model): string
    {
        $aliasMap = [
            'gemini' => 'gemini-pro',
            'gemini-pro' => 'gemini-pro',
            'gemini-1' => 'gemini-pro',
            'gpt-like' => 'gemini-pro'
        ];

        $value = trim((string)$model);
        $key = strtolower($value);

        if (preg_match('#^models/([^/]+)$#i', $key, $matches)) {
            return $matches[1];
        }

        if (isset($aliasMap[$key])) {
            return $aliasMap[$key];
        }

        return $value;
    }

    use ChatMessageSanitizerTrait;

    public function supportsStreaming(): bool
    {
        return false;
    }

    public function generate(array $request): array
    {
        $configuredEndpoint = $this->config['endpoint'] ?? null;
        // allow overriding API key per-request via request param or metadata
        $apiKey = $request['provider_api_key'] ?? $request['metadata']['provider_api_key'] ?? $this->config['api_key'] ?? null;
        $requestedModel = $request['model'] ?? $this->config['model'] ?? null;
        $timeout = (int)($this->config['timeout'] ?? 120);

        if (!$configuredEndpoint) {
            return ['ok' => false, 'error' => 'Gemini endpoint is missing'];
        }
        if (!$apiKey) {
            return ['ok' => false, 'error' => 'Gemini API key is missing'];
        }
        if (!$requestedModel) {
            return ['ok' => false, 'error' => 'Gemini model is missing'];
        }

        $logger = new \AIStudio\Services\Logger(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'ai-provider.log');

        // Normalize requested model and prepare fallback list
        $requestedModel = $this->normalizeModel((string)$requestedModel);
        $fallbacks = [$requestedModel, 'gemini-3.6-flash', 'gemini-2.5-flash'];

        // Remove duplicates while preserving order
        $seen = [];
        $modelsToTry = [];
        foreach ($fallbacks as $m) {
            if (!$m) continue;
            if (in_array($m, $seen, true)) continue;
            $seen[] = $m;
            $modelsToTry[] = $m;
        }

        $rawMessages = $this->sanitizeChatMessages($request['messages'] ?? []);
        // Build a simple text content from messages (role labels + content)
        $parts = [];
        foreach ($rawMessages as $m) {
            $role = $m['role'] ?? 'user';
            $parts[] = strtoupper($role) . ': ' . ($m['content'] ?? '');
        }
        $textContent = implode("\n", $parts);

        $finalError = null;
        $attemptsForLogging = 0;
        $startTimeOverall = microtime(true);

        foreach ($modelsToTry as $model) {
            $model = $this->normalizeModel((string)$model);
            // First, try the Interactions API (recommended) using v1beta/interactions
            $interactionsEndpoint = 'https://generativelanguage.googleapis.com/v1beta/interactions';
            // Interactions REST expects top-level `model` and `input` for simple calls
            $interactionsPayload = [
                'model' => $model,
                'input' => $textContent,
                'store' => false,
            ];

            $headers = ['Content-Type' => 'application/json', 'x-goog-api-key' => $apiKey];

            $attempt = 0;
            $maxAttempts = 3;
            $resp = null;
            $start = microtime(true);

            // Helper to perform request with retries
            $doRequestWithRetries = function ($endpoint, $payload) use ($timeout, $maxAttempts, &$attemptsForLogging, &$start) {
                $attemptLocal = 0;
                $lastResp = null;
                while ($attemptLocal < $maxAttempts) {
                    $attemptLocal++;
                    $attemptsForLogging++;
                    $lastResp = HttpClient::postJson($endpoint, $payload, ['Content-Type' => 'application/json', 'x-goog-api-key' => $this->config['api_key'] ?? ''], $timeout);
                    $status = $lastResp['status'] ?? 0;
                    if (!empty($lastResp['ok'])) {
                        return $lastResp;
                    }
                    if ($status >= 500 && $attemptLocal < $maxAttempts) {
                        usleep((int)(pow(2, $attemptLocal - 1) * 100000));
                        continue;
                    }
                    break;
                }
                return $lastResp;
            };

            // Try Interactions first
            $resp = null;
            $resp = HttpClient::postJson($interactionsEndpoint, $interactionsPayload, $headers, $timeout);
            $attempt = 1;
            $attemptsForLogging++;
            $status = $resp['status'] ?? 0;
            if (empty($resp['ok']) && $status >= 500) {
                // on 5xx, retry up to maxAttempts
                $attempt = 0;
                $start = microtime(true);
                while ($attempt < $maxAttempts) {
                    $attempt++;
                    $attemptsForLogging++;
                    $resp = HttpClient::postJson($interactionsEndpoint, $interactionsPayload, $headers, $timeout);
                    $status = $resp['status'] ?? 0;
                    if (!empty($resp['ok'])) break;
                    if ($status >= 500 && $attempt < $maxAttempts) {
                        usleep((int)(pow(2, $attempt - 1) * 100000));
                        continue;
                    }
                    break;
                }
            }

            $duration = microtime(true) - $start;
            // Prepare logging entry (without API key)
            // Prefer logging the payload we sent for visibility
            $logPayload = $interactionsPayload;
            // Remove any sensitive fields
            if (is_array($logPayload) && isset($logPayload['api_key'])) unset($logPayload['api_key']);
            $logger->info(sprintf('gemini request model_requested=%s model_used=%s endpoint=%s attempts=%d duration=%.3f status=%s payload=%s',
                $requestedModel,
                $model,
                $interactionsEndpoint,
                $attempt,
                $duration,
                $resp['status'] ?? 'n/a',
                json_encode($logPayload)
            ));

            // Always log full response (body trimmed to 4000 chars)
            $bodyForLog = is_string($resp['body'] ?? '') ? substr($resp['body'], 0, 4000) : json_encode($resp['body'] ?? null);
            $logger->debug(sprintf('gemini response model=%s status=%s body=%s', $model, $resp['status'] ?? 'n/a', $bodyForLog));

            if (empty($resp['ok'])) {
                // record last error and try generateContent fallback for this model
                $finalError = ['status' => $resp['status'] ?? null, 'body' => $resp['body'] ?? null, 'error' => $resp['error'] ?? null, 'model' => $model, 'attempts' => $attempt];
                // Fall back to generateContent per-model endpoint below
            } else {
                // Successful response from Interactions API; parse below
                $data = $resp['response'];
                // parse interaction-style outputs
                $text = '';

                $extractText = function ($value) use (&$text, &$extractText) {
                    if (is_string($value)) {
                        $text .= ($text === '' ? '' : "\n") . $value;
                        return;
                    }
                    if (!is_array($value)) {
                        return;
                    }
                    if (isset($value['text']) && is_string($value['text'])) {
                        $text .= ($text === '' ? '' : "\n") . $value['text'];
                    }
                    if (isset($value['parts']) && is_array($value['parts'])) {
                        foreach ($value['parts'] as $part) {
                            $extractText($part);
                        }
                    }
                    if (isset($value['content'])) {
                        $extractText($value['content']);
                        return;
                    }
                    // Recursively process sequential arrays, such as content arrays or nested lists
                    if (array_values($value) === $value) {
                        foreach ($value as $item) {
                            $extractText($item);
                        }
                    }
                };

                $extractOutput = function ($output) use (&$extractText) {
                    if (!is_array($output)) {
                        return;
                    }
                    if (isset($output['content'])) {
                        $extractText($output['content']);
                        return;
                    }
                    if (isset($output['parts']) || isset($output['text'])) {
                        $extractText($output);
                    }
                    if (isset($output['type']) && $output['type'] === 'model_output' && isset($output['content'])) {
                        $extractText($output['content']);
                    }
                };

                if (isset($data['outputs']) && is_array($data['outputs'])) {
                    foreach ($data['outputs'] as $out) {
                        $extractOutput($out);
                        if ($text !== '') break;
                    }
                }

                if ($text === '' && isset($data['interaction']['outputs']) && is_array($data['interaction']['outputs'])) {
                    foreach ($data['interaction']['outputs'] as $out) {
                        $extractOutput($out);
                        if ($text !== '') break;
                    }
                }

                if ($text === '' && isset($data['steps']) && is_array($data['steps'])) {
                    foreach ($data['steps'] as $step) {
                        if (isset($step['outputs']) && is_array($step['outputs'])) {
                            foreach ($step['outputs'] as $out) {
                                $extractOutput($out);
                                if ($text !== '') {
                                    break 2;
                                }
                            }
                        }
                        $extractOutput($step);
                        if ($text !== '') {
                            break;
                        }
                    }
                }

                if ($text === '') {
                    $text = json_encode($data);
                }

                $totalDuration = microtime(true) - $startTimeOverall;
                $logger->info(sprintf('gemini success model_requested=%s model_used=%s endpoint=%s attempts=%d total_duration=%.3f status=%s',
                    $requestedModel, $model, $interactionsEndpoint, $attemptsForLogging, $totalDuration, $resp['status'] ?? 'n/a'
                ));

                return [
                    'ok' => true,
                    'text' => $text,
                    'meta' => $data,
                    'tokens' => $data['usage'] ?? null,
                    'cost' => null,
                    'model_used' => $model,
                    'attempts' => $attemptsForLogging,
                ];
            }

            // Successful response: parse
            $data = $resp['response'];
            if (!is_array($data)) {
                // Unexpected non-JSON
                $finalError = ['status' => $resp['status'] ?? null, 'body' => $resp['body'] ?? null, 'error' => 'Non-JSON response', 'model' => $model, 'attempts' => $attempt];
                continue;
            }

            if (isset($data['error'])) {
                $finalError = ['status' => $resp['status'] ?? null, 'body' => $resp['body'] ?? null, 'error' => $data['error'], 'model' => $model, 'attempts' => $attempt];
                continue;
            }

            // Attempt to extract text from generateContent response shapes
            $text = '';
            // Preferred: candidates -> content -> parts -> text
            if (isset($data['candidates']) && is_array($data['candidates']) && isset($data['candidates'][0]['content'])) {
                $candidateContent = $data['candidates'][0]['content'];
                if (isset($candidateContent['parts']) && is_array($candidateContent['parts'])) {
                    foreach ($candidateContent['parts'] as $p) {
                        if (isset($p['text'])) $text .= ($text === '' ? '' : "\n") . $p['text'];
                    }
                } elseif (isset($candidateContent['text'])) {
                    $text = $candidateContent['text'];
                }
            }
            // Fallback: top-level contents -> text or parts
            if ($text === '' && isset($data['contents']) && is_array($data['contents'])) {
                foreach ($data['contents'] as $cont) {
                    if (isset($cont['parts']) && is_array($cont['parts'])) {
                        foreach ($cont['parts'] as $p) {
                            if (isset($p['text'])) $text .= ($text === '' ? '' : "\n") . $p['text'];
                        }
                    } elseif (isset($cont['text'])) {
                        $text .= ($text === '' ? '' : "\n") . $cont['text'];
                    }
                }
            }

            if ($text === '') {
                // As last resort, stringify response
                $text = json_encode($data);
            }

            $totalDuration = microtime(true) - $startTimeOverall;
            // Final success log
            $logger->info(sprintf('gemini success model_requested=%s model_used=%s endpoint=%s attempts=%d total_duration=%.3f status=%s',
                $requestedModel, $model, $endpoint, $attemptsForLogging, $totalDuration, $resp['status'] ?? 'n/a'
            ));

            return [
                'ok' => true,
                'text' => $text,
                'meta' => $data,
                'tokens' => $data['usage'] ?? null,
                'cost' => null,
                'model_used' => $model,
                'attempts' => $attemptsForLogging,
            ];
        }

        // All models failed
        $totalDuration = microtime(true) - $startTimeOverall;
        $logger->error(sprintf('gemini all models failed model_requested=%s attempts=%d duration=%.3f last_error=%s', $requestedModel, $attemptsForLogging, $totalDuration, json_encode($finalError)));

        return ['ok' => false, 'error' => 'Gemini provider failed for all candidate models', 'model_requested' => $requestedModel, 'attempts' => $attemptsForLogging, 'last_error' => $finalError];
    }

    public function stream(array $request): iterable
    {
        yield ['ok' => false, 'error' => 'Gemini streaming not implemented'];
    }
}
