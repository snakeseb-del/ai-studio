<?php
namespace AIStudio\Services\AI\Manager;

use AIStudio\Services\AI\Contracts\AIProviderInterface;
use AIStudio\Services\Logger;

class AIProviderManager
{
    private array $providers = [];
    private array $config = [];
    private Logger $logger;

    public function __construct(array $config, Logger $logger)
    {
        $this->config = $config;
        $this->logger = $logger;
    }

    public function registerProvider(AIProviderInterface $provider): void
    {
        $this->providers[$provider->getName()] = $provider;
    }

    public function getProvider(string $name): ?AIProviderInterface
    {
        return $this->providers[$name] ?? null;
    }

    public function getDefaultProviderName(): ?string
    {
        return $this->config['default_provider'] ?? null;
    }

    public function resolveProvider(array $params = []): ?AIProviderInterface
    {
        $providerName = $params['provider'] ?? $params['provider_name'] ?? null;
        if (!$providerName) {
            $providerName = $this->config['default_provider'] ?? null;
        }

        if (!$providerName) {
            return null;
        }

        return $this->getProvider($providerName);
    }

    public function generate(array $request): array
    {
        $provider = $this->resolveProvider($request);
        if (!$provider) {
            return ['ok' => false, 'error' => 'AI provider not found', 'provider' => $request['provider'] ?? null];
        }

        $start = microtime(true);
        try {
            $result = $provider->generate($request);
        } catch (\Throwable $e) {
            $duration = microtime(true) - $start;
            $this->logger->error(sprintf(
                'ai-provider exception provider=%s model=%s duration=%.3f error=%s',
                $provider->getName(),
                $request['model'] ?? ($this->config['providers'][$provider->getName()]['model'] ?? 'unknown'),
                $duration,
                $e->getMessage()
            ));

            return [
                'ok' => false,
                'error' => 'AI provider error: ' . $e->getMessage(),
                'provider' => $provider->getName(),
            ];
        }
        $duration = microtime(true) - $start;

        $this->logger->info(sprintf(
            'ai-provider request provider=%s model=%s duration=%.3f status=%s',
            $provider->getName(),
            $request['model'] ?? ($this->config['providers'][$provider->getName()]['model'] ?? 'unknown'),
            $duration,
            $result['ok'] ? 'ok' : 'error'
        ));

        if (isset($result['tokens'])) {
            $this->logger->info(sprintf('ai-provider tokens=%s', json_encode($result['tokens'])));
        }
        if (isset($result['cost'])) {
            $this->logger->info(sprintf('ai-provider cost=%s', json_encode($result['cost'])));
        }
        if (!$result['ok'] && isset($result['error'])) {
            $this->logger->error(sprintf('ai-provider error=%s', $result['error']));
        }

        return $result;
    }
}
