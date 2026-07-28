<?php
namespace AIStudio\Modules\AiChat\Services;

class MessageTransformService
{
    private const TOKEN_RATIO = 0.25; // Approximation: 4 chars = 1 token

    public function countTokens(string $content): int
    {
        // Rough estimate: most tokens are roughly 1-4 chars
        $charCount = strlen($content);
        return (int)ceil($charCount * self::TOKEN_RATIO);
    }

    public function formatMessageForAPI(array $message): array
    {
        return [
            'role' => $message['role'],
            'content' => $message['content']
        ];
    }

    public function formatConversationForAPI(array $conversation): array
    {
        return [
            'id' => $conversation['id'],
            'title' => $conversation['title'],
            'model' => $conversation['model'],
            'messages' => array_map(
                fn($m) => $this->formatMessageForAPI($m),
                $conversation['messages']
            ),
            'metadata' => $conversation['metadata'] ?? []
        ];
    }

    public function sanitizeMessage(string $content): string
    {
        // Remove any potentially harmful content
        $content = strip_tags($content, '<b><i><code><pre><ul><ol><li>');
        $content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
        return trim($content);
    }

    public function truncateMessage(string $content, int $maxLength): string
    {
        if (strlen($content) <= $maxLength) {
            return $content;
        }

        return substr($content, 0, $maxLength - 3) . '...';
    }
}
