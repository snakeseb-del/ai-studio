<?php
namespace AIStudio\Modules\PromptBuilder;

use AIStudio\Services\Logger;

class Repository
{
    private string $storagePath;
    private string $promptsFile;
    private ?Logger $logger;

    public function __construct(?Logger $logger = null)
    {
        $this->logger = $logger;
        $this->storagePath = __DIR__ . '/../../storage/prompt-builder';
        $this->promptsFile = $this->storagePath . '/prompts.json';

        if (!is_dir($this->storagePath)) {
            @mkdir($this->storagePath, 0755, true);
        }

        if (!file_exists($this->promptsFile)) {
            file_put_contents($this->promptsFile, json_encode([]));
        }
    }

    public function savePrompt(array $prompt): bool
    {
        try {
            $prompts = $this->loadAll();
            $prompts[$prompt['id']] = $prompt;

            return file_put_contents(
                $this->promptsFile,
                json_encode($prompts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ) !== false;
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to save prompt: {$e->getMessage()}");
            return false;
        }
    }

    public function getPrompt(string $id): ?array
    {
        try {
            $prompts = $this->loadAll();
            return $prompts[$id] ?? null;
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to get prompt: {$e->getMessage()}");
            return null;
        }
    }

    public function listPrompts(): array
    {
        try {
            return array_values($this->loadAll());
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to list prompts: {$e->getMessage()}");
            return [];
        }
    }

    public function deletePrompt(string $id): bool
    {
        try {
            $prompts = $this->loadAll();
            unset($prompts[$id]);

            return file_put_contents(
                $this->promptsFile,
                json_encode($prompts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ) !== false;
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to delete prompt: {$e->getMessage()}");
            return false;
        }
    }

    private function loadAll(): array
    {
        if (!file_exists($this->promptsFile)) {
            return [];
        }

        $content = file_get_contents($this->promptsFile);
        return json_decode($content, true) ?? [];
    }
}
