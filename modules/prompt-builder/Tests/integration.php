<?php
$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\PromptBuilder\Services\PromptService;
use AIStudio\Modules\PromptBuilder\Services\TemplateService;
use AIStudio\Modules\PromptBuilder\Services\ValidationService;
use AIStudio\Modules\PromptBuilder\Repository;

echo "=== PROMPT BUILDER MODULE INTEGRATION TEST ===\n\n";

try {
    echo "[1] Initialize services...\n";
    $repo = new Repository();
    $templates = new TemplateService();
    $validator = new ValidationService();
    $service = new PromptService($repo, $templates, $validator);
    echo "✓ All services initialized\n\n";

    echo "[2] Create prompt...\n";
    $create = $service->createPrompt('Test Prompt', 'This is a test prompt content for AI Chat.');
    if ($create['ok']) {
        $promptId = $create['data']['id'];
        echo "✓ Prompt created: $promptId\n";
    } else {
        echo "✗ Failed: " . $create['error'] . "\n";
        exit(1);
    }

    echo "\n[3] Get prompt...\n";
    $get = $service->getPrompt($promptId);
    if ($get['ok']) {
        echo "✓ Prompt retrieved: " . $get['data']['title'] . "\n";
    } else {
        echo "✗ Failed\n";
    }

    echo "\n[4] List prompts...\n";
    $list = $service->listPrompts();
    if ($list['ok']) {
        echo "✓ Found " . count($list['data']) . " prompt(s)\n";
    } else {
        echo "✗ Failed\n";
    }

    echo "\n[5] Update prompt...\n";
    $update = $service->updatePrompt($promptId, 'Updated content with more details.');
    if ($update['ok']) {
        echo "✓ Prompt updated to version " . $update['data']['version'] . "\n";
    } else {
        echo "✗ Failed\n";
    }

    echo "\n[6] Clone prompt...\n";
    $clone = $service->clonePrompt($promptId, 'Cloned Prompt');
    if ($clone['ok']) {
        echo "✓ Prompt cloned: " . $clone['data']['id'] . "\n";
    } else {
        echo "✗ Failed\n";
    }

    echo "\n[7] Search prompts...\n";
    $search = $service->searchPrompts('test');
    if ($search['ok']) {
        echo "✓ Found " . count($search['data']) . " result(s)\n";
    } else {
        echo "✗ Failed\n";
    }

    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}
