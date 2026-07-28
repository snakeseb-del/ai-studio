<?php
namespace AIStudio\Modules\AiChat\Services;

use AIStudio\Services\AI\Manager\AIProviderFactory;
use AIStudio\Services\AI\Manager\AIProviderManager;
use AIStudio\Services\AI\AIConfig;
use AIStudio\Services\Logger;

class AIProviderService
{
    private AIProviderManager $manager;
    private Logger $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
        $config = AIConfig::load();
        $this->manager = new AIProviderManager($config, $logger);
        $this->registerProviders($config);
    }

    private function registerProviders(array $config): void
    {
        $factory = new AIProviderFactory();
        foreach ($config['providers'] ?? [] as $name => $providerConfig) {
            $provider = $factory->make($name, $providerConfig);
            if ($provider !== null) {
                $this->manager->registerProvider($provider);
            }
        }
    }

    public function generate(array $request): array
    {
        return $this->manager->generate($request);
    }

    public function getManager(): AIProviderManager
    {
        return $this->manager;
    }
}
