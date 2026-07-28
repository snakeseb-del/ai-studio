<?php
namespace AIStudio\Services\AI;

use AIStudio\Services\Config;
use AIStudio\Services\Env;

class AIConfig
{
    public static function load(): array
    {
        Env::load(__DIR__ . '/../../.env');
        $config = Config::load();
        $aiConfig = $config['ai'] ?? [];

        $defaultProvider = $aiConfig['default_provider'] ?? null;
        if (!$defaultProvider && Env::get('AI_DEFAULT_PROVIDER')) {
            $aiConfig['default_provider'] = Env::get('AI_DEFAULT_PROVIDER');
        }

        $providers = $aiConfig['providers'] ?? [];
        foreach ($providers as $name => $providerConfig) {
            $keyPrefix = strtoupper(str_replace([' ', '-', '.'], '_', $name));
            if (!isset($providerConfig['api_key']) || $providerConfig['api_key'] === '') {
                $providerConfig['api_key'] = Env::get($keyPrefix . '_API_KEY', $providerConfig['api_key'] ?? '');
            }
            if (!isset($providerConfig['endpoint']) || $providerConfig['endpoint'] === '') {
                $providerConfig['endpoint'] = Env::get($keyPrefix . '_ENDPOINT', $providerConfig['endpoint'] ?? '');
            }
            if (!isset($providerConfig['host']) || $providerConfig['host'] === '') {
                $providerConfig['host'] = Env::get($keyPrefix . '_HOST', $providerConfig['host'] ?? '');
            }
            if (!isset($providerConfig['model']) || $providerConfig['model'] === '') {
                $providerConfig['model'] = Env::get($keyPrefix . '_MODEL', $providerConfig['model'] ?? '');
            }
            $providers[$name] = $providerConfig;
        }

        $aiConfig['providers'] = $providers;
        return $aiConfig;
    }

    public static function getProviderConfig(string $providerName): array
    {
        $config = self::load();
        return $config['providers'][$providerName] ?? [];
    }
}
