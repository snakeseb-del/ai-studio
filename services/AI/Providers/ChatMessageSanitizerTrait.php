<?php
namespace AIStudio\Services\AI\Providers;

trait ChatMessageSanitizerTrait
{
    private function sanitizeChatMessages(array $messages): array
    {
        $result = [];
        foreach (array_values($messages) as $message) {
            if (!is_array($message)) {
                continue;
            }

            $role = $message['role'] ?? null;
            $content = $message['content'] ?? null;

            if (!is_string($role) || $role === '') {
                continue;
            }
            if (!is_string($content) && !is_numeric($content)) {
                continue;
            }

            $sanitized = [
                'role' => $role,
                'content' => (string)$content,
            ];

            if (isset($message['name']) && is_string($message['name'])) {
                $sanitized['name'] = $message['name'];
            }

            $result[] = $sanitized;
        }

        return $result;
    }
}
