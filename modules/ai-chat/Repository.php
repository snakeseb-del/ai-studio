<?php
namespace AIStudio\Modules\AiChat;

use AIStudio\Services\Logger;

class Repository
{
    private string $storagePath;
    private string $conversationsFile;
    private ?Logger $logger;

    public function __construct(?Logger $logger = null)
    {
        $this->logger = $logger;
        $this->storagePath = __DIR__ . '/../../storage/ai-chat';
        $this->conversationsFile = $this->storagePath . '/conversations.json';

        if (!is_dir($this->storagePath)) {
            @mkdir($this->storagePath, 0755, true);
        }

        if (!file_exists($this->conversationsFile)) {
            file_put_contents($this->conversationsFile, json_encode([]));
        }
    }

    public function saveConversation(array $conversation): bool
    {
        try {
            $conversations = $this->loadAllConversations();
            $conversations[$conversation['id']] = $conversation;

            $result = file_put_contents(
                $this->conversationsFile,
                json_encode($conversations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            $this->logger?->debug("Conversation saved: {$conversation['id']}");
            return $result !== false;
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to save conversation: {$e->getMessage()}");
            return false;
        }
    }

    public function getConversation(string $id): ?array
    {
        try {
            $conversations = $this->loadAllConversations();
            return $conversations[$id] ?? null;
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to get conversation: {$e->getMessage()}");
            return null;
        }
    }

    public function listConversations(): array
    {
        try {
            return array_values($this->loadAllConversations());
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to list conversations: {$e->getMessage()}");
            return [];
        }
    }

    public function deleteConversation(string $id): bool
    {
        try {
            $conversations = $this->loadAllConversations();
            unset($conversations[$id]);

            $result = file_put_contents(
                $this->conversationsFile,
                json_encode($conversations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            );

            $this->logger?->debug("Conversation deleted: {$id}");
            return $result !== false;
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to delete conversation: {$e->getMessage()}");
            return false;
        }
    }

    private function loadAllConversations(): array
    {
        if (!file_exists($this->conversationsFile)) {
            return [];
        }

        $content = file_get_contents($this->conversationsFile);
        return json_decode($content, true) ?? [];
    }
}
