<?php
namespace AIStudio\Modules\AiChat\Services;

class ContextService
{
    public function buildContext(array $conversation, array $systemContext = []): array
    {
        $context = [
            'conversation_id' => $conversation['id'],
            'model' => $conversation['model'],
            'message_count' => count($conversation['messages']),
            'total_tokens' => array_sum(array_map(
                fn($m) => $m['tokens_used'] ?? 0,
                $conversation['messages']
            )),
            'metadata' => $conversation['metadata'] ?? [],
            'system_context' => $systemContext
        ];

        return $context;
    }

    public function buildSystemPrompt(?array $instructions = null, ?array $constraints = null): string
    {
        $prompt = "You are Claude, an AI assistant created by Anthropic.";

        if ($instructions) {
            $prompt .= "\n\nInstructions:\n" . implode("\n", $instructions);
        }

        if ($constraints) {
            $prompt .= "\n\nConstraints:\n" . implode("\n", $constraints);
        }

        return $prompt;
    }

    public function extractContext(array $messages, int $window = 10): array
    {
        $recent = array_slice($messages, -$window);
        $context = [
            'recent_messages' => $recent,
            'message_count' => count($messages),
            'total_messages_available' => count($messages)
        ];

        return $context;
    }
}
