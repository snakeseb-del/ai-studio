<?php
namespace AIStudio\Services\AI\Manager;

use AIStudio\Services\AI\Contracts\AIProviderInterface;

class AIProviderFactory
{
    private const SPECIAL_CASES = [
        'openai' => 'OpenAI',
        'deepseek' => 'DeepSeek',
    ];

    public function make(string $providerName, array $config): ?AIProviderInterface
    {
        $normalized = strtolower(trim($providerName));
        if (isset(self::SPECIAL_CASES[$normalized])) {
            $classBase = self::SPECIAL_CASES[$normalized];
        } else {
            $classBase = implode('', array_map('ucfirst', preg_split('/[\s\-_]+/', $normalized, -1, PREG_SPLIT_NO_EMPTY)));
        }

        $className = 'AIStudio\\Services\\AI\\Providers\\' . $classBase . 'Provider';
        if (!class_exists($className)) {
            return null;
        }

        return new $className($config);
    }
}
