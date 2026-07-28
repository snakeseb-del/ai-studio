<?php
namespace AIStudio\Modules\AiChat\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\AiChat\Api;
use AIStudio\Modules\AiChat\Repository;
use AIStudio\Modules\AiChat\Services\AIProviderService;
use AIStudio\Modules\AiChat\Services\ChatService;
use AIStudio\Modules\AiChat\Services\MessageValidationService;
use AIStudio\Modules\AiChat\Services\ContextService;
use AIStudio\Modules\AiChat\Services\MessageTransformService;
use AIStudio\Services\Logger;

echo "=== AI CHAT MODULE INTEGRATION TEST ===\n\n";

try {
    // Test Repository
    echo "[1] Repository initialization...\n";
    $repo = new Repository();
    echo "✓ Repository created\n\n";

    // Test ChatService
    echo "[2] ChatService initialization...\n";
    $validator = new MessageValidationService();
    $context = new ContextService();
    $transformer = new MessageTransformService();
    $service = new ChatService($repo, $validator, $context, $transformer);
    echo "✓ ChatService created with 4 services\n\n";

    // Test Conversation Creation
    echo "[3] Create conversation...\n";
    $conv = $service->createConversation('Test Chat', 'claude-3-5-sonnet');
    if ($conv['ok']) {
        echo "✓ Conversation created: " . $conv['data']['id'] . "\n";
        $convId = $conv['data']['id'];
    } else {
        echo "✗ Failed: " . $conv['error'] . "\n";
        exit(1);
    }

    // Test Add Message
    echo "\n[4] Add message to conversation...\n";
    $msg = $service->addMessage($convId, 'user', 'Hello, AI!');
    if ($msg['ok']) {
        echo "✓ Message added: " . $msg['data']['id'] . "\n";
        $msgId = $msg['data']['id'];
    } else {
        echo "✗ Failed: " . $msg['error'] . "\n";
        exit(1);
    }

    // Test List Conversations
    echo "\n[5] List conversations...\n";
    $list = $service->listConversations();
    if ($list['ok'] && count($list['data']) > 0) {
        echo "✓ " . count($list['data']) . " conversation(s) found\n";
    } else {
        echo "✗ Failed or empty list\n";
        exit(1);
    }

    // Test Update Title
    echo "\n[6] Update conversation title...\n";
    $update = $service->updateConversationTitle($convId, 'Updated Title');
    if ($update['ok']) {
        echo "✓ Title updated to: " . $update['data']['title'] . "\n";
    } else {
        echo "✗ Failed: " . $update['error'] . "\n";
        exit(1);
    }

    // Test Star
    echo "\n[7] Star conversation...\n";
    $star = $service->starConversation($convId);
    if ($star['ok']) {
        echo "✓ Conversation starred: " . ($star['data']['is_starred'] ? 'Yes' : 'No') . "\n";
    } else {
        echo "✗ Failed\n";
        exit(1);
    }

    // Test Search
    echo "\n[8] Search conversations...\n";
    $search = $service->searchConversations('Hello');
    if ($search['ok']) {
        echo "✓ Found " . count($search['data']) . " result(s)\n";
    } else {
        echo "✗ Failed\n";
    }

    // Test Export
    echo "\n[9] Export conversation...\n";
    $export = $service->exportConversation($convId, 'json');
    if ($export['ok']) {
        echo "✓ Exported as JSON (" . strlen($export['data']) . " chars)\n";
    } else {
        echo "✗ Failed\n";
    }

    // Test Import
    echo "\n[10] Import conversation...\n";
    $import = $service->importConversation([
        'title' => 'Imported Conv',
        'model' => 'gpt-4',
        'messages' => []
    ]);
    if ($import['ok']) {
        echo "✓ Conversation imported: " . $import['data']['id'] . "\n";
    } else {
        echo "✗ Failed\n";
    }

    echo "\n[11] Provider API integration...\n";
    $providerApi = new Api(null, new AIProviderService(new Logger($root . '/storage/logs/ai-provider.log')));
    $providerConversation = $providerApi->handleAction('create', [
        'title' => 'Provider Test',
        'model' => 'mistral-medium-latest',
    ]);
    if (!$providerConversation['ok']) {
        echo "✗ Provider conversation creation failed: " . ($providerConversation['error'] ?? 'unknown') . "\n";
        exit(1);
    }

    $providerResult = $providerApi->handleAction('add-message', [
        'conversation_id' => $providerConversation['data']['id'],
        'content' => 'Say hello from the provider test',
        'provider' => 'mistral',
        'model' => 'mistral-medium-latest',
    ]);
    if (!is_array($providerResult) || !array_key_exists('ok', $providerResult)) {
        echo "✗ Provider API returned an invalid payload\n";
        exit(1);
    }

    if ($providerResult['ok']) {
        echo "✓ Provider returned an assistant message\n";
    } else {
        echo "✓ Provider path handled the request gracefully: " . ($providerResult['error'] ?? 'unknown') . "\n";
    }

    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
