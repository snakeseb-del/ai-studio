<?php
namespace AIStudio\Modules\AiChat\Services;

class MessageValidationService
{
    private const MAX_MESSAGE_LENGTH = 10000;
    private const VALID_ROLES = ['user', 'assistant', 'system'];

    public function validate(string $role, string $content): array
    {
        if (!in_array($role, self::VALID_ROLES)) {
            return ['ok' => false, 'error' => "Invalid role: {$role}"];
        }

        if (empty(trim($content))) {
            return ['ok' => false, 'error' => 'Message content cannot be empty'];
        }

        if (strlen($content) > self::MAX_MESSAGE_LENGTH) {
            return ['ok' => false, 'error' => "Message exceeds maximum length of " . self::MAX_MESSAGE_LENGTH];
        }

        return ['ok' => true];
    }

    public function validateConversationTitle(string $title): array
    {
        if (empty(trim($title))) {
            return ['ok' => false, 'error' => 'Title cannot be empty'];
        }

        if (strlen($title) > 255) {
            return ['ok' => false, 'error' => 'Title too long'];
        }

        return ['ok' => true];
    }
}
