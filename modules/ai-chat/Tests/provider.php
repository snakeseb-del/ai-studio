<?php
namespace AIStudio\Modules\AiChat\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Services\AI\AIConfig;
use AIStudio\Services\AI\Manager\AIProviderManager;
use AIStudio\Services\AI\Manager\AIProviderFactory;
use AIStudio\Services\AI\Providers\GeminiProvider;
use AIStudio\Services\AI\Providers\MistralProvider;
use AIStudio\Services\AI\Providers\OllamaProvider;

function assertCondition(bool $condition, string $message): void
{
    if (!$condition) {
        echo "✗ FAIL: {$message}\n";
        exit(1);
    }
    echo "✓ {$message}\n";
}

echo "=== AI PROVIDER TESTS ===\n\n";

$aiConfig = AIConfig::load();
assertCondition(is_array($aiConfig), 'AIConfig loaded');
assertCondition(isset($aiConfig['providers']), 'AIConfig providers available');

$factory = new AIProviderFactory();
$ollamaConfig = $aiConfig['providers']['ollama'] ?? ['host' => 'http://127.0.0.1:11434', 'model' => 'llama3'];
$mistralConfig = $aiConfig['providers']['mistral'] ?? ['endpoint' => 'https://api.mistral.ai/v1/chat/completions', 'model' => 'mistral-medium-latest'];

echo "[1] Ollama provider graceful failure...\n";
$ollama = new OllamaProvider($ollamaConfig);
$result = $ollama->generate(['messages' => [['role' => 'user', 'content' => 'Hello']]]);
assertCondition(isset($result['ok']) && $result['ok'] === false, 'Ollama provider returns false when unavailable or misconfigured');
assertCondition(isset($result['error']), 'Ollama provider returns error message');

echo "[2] Mistral provider missing API key...\n";
$mistralMissingKey = new MistralProvider(['endpoint' => $mistralConfig['endpoint'] ?? '', 'model' => 'mistral-medium-latest']);
$result = $mistralMissingKey->generate(['messages' => [['role' => 'user', 'content' => 'Hello']]]);
assertCondition($result['ok'] === false, 'Mistral provider returns false when API key missing');
assertCondition(stripos($result['error'] ?? '', 'missing') !== false, 'Mistral provider reports missing API key');

echo "[3] Gemini provider normalizes API model IDs...\n";
$gemini = new GeminiProvider(['api_key' => 'test', 'endpoint' => 'https://example.test']);
$method = new \ReflectionMethod($gemini, 'normalizeModel');
$method->setAccessible(true);
$normalized = $method->invoke($gemini, 'models/gemini-3.6-flash');
assertCondition($normalized === 'gemini-3.6-flash', 'Gemini provider strips models/ prefix from API model IDs');

echo "[4] Provider missing model returns error...\n";
$mistralMissingModel = new MistralProvider(['api_key' => 'test', 'endpoint' => $mistralConfig['endpoint'] ?? '']);
$result = $mistralMissingModel->generate(['messages' => [['role' => 'user', 'content' => 'Hello']]]);
assertCondition($result['ok'] === false, 'Mistral returns false when model is missing');
assertCondition(stripos($result['error'] ?? '', 'model is missing') !== false, 'Mistral reports model missing');

echo "[5] Provider manager handles absent provider...\n";
$manager = new AIProviderManager(['default_provider' => 'ollama', 'providers' => ['ollama' => $ollamaConfig]], new \AIStudio\Services\Logger($root . '/storage/logs/ai-provider.log'));
$manager->registerProvider($ollama);
$result = $manager->generate(['messages' => [['role' => 'user', 'content' => 'Hello']], 'provider' => 'unknown', 'model' => 'llama3']);
assertCondition($result['ok'] === false, 'Manager returns false for unknown provider');
assertCondition(stripos($result['error'] ?? '', 'not found') !== false, 'Manager error indicates provider not found');

echo "[6] Default provider selection works...\n";
$managerDefault = new AIProviderManager(['default_provider' => 'ollama', 'providers' => ['ollama' => $ollamaConfig]], new \AIStudio\Services\Logger($root . '/storage/logs/ai-provider.log'));
$managerDefault->registerProvider($ollama);
$result = $managerDefault->generate(['messages' => [['role' => 'user', 'content' => 'Hello']]]);
assertCondition($result['ok'] === false, 'Manager uses default provider when none specified');
assertCondition(isset($result['error']), 'Default provider generation returns error due to unavailable service but no fatal error');

echo "[7] Provider factory creates provider instances...\n";
$created = $factory->make('mistral', $mistralConfig);
assertCondition($created instanceof \AIStudio\Services\AI\Contracts\AIProviderInterface, 'Factory created Mistral provider instance');

echo "\n✅ AI PROVIDER TESTS COMPLETED\n";
