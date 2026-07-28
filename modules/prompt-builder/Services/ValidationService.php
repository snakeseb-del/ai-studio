<?php
namespace AIStudio\Modules\PromptBuilder\Services;

class ValidationService
{
    private const MAX_TITLE_LENGTH = 255;
    private const MAX_CONTENT_LENGTH = 50000;
    private const MIN_CONTENT_LENGTH = 10;

    public function validatePrompt(string $title, string $content): array
    {
        if (empty(trim($title))) {
            return ['ok' => false, 'error' => 'Title cannot be empty'];
        }

        if (strlen($title) > self::MAX_TITLE_LENGTH) {
            return ['ok' => false, 'error' => "Title exceeds {self::MAX_TITLE_LENGTH} characters"];
        }

        if (strlen($content) < self::MIN_CONTENT_LENGTH) {
            return ['ok' => false, 'error' => "Content must be at least {self::MIN_CONTENT_LENGTH} characters"];
        }

        if (strlen($content) > self::MAX_CONTENT_LENGTH) {
            return ['ok' => false, 'error' => "Content exceeds {self::MAX_CONTENT_LENGTH} characters"];
        }

        return ['ok' => true];
    }

    public function validateCategory(string $category): bool
    {
        $valid = ['general', 'system', 'chat', 'code', 'analysis', 'creative', 'custom'];
        return in_array($category, $valid);
    }

    public function validateTags(array $tags): bool
    {
        if (count($tags) > 10) {
            return false;
        }

        foreach ($tags as $tag) {
            if (!is_string($tag) || strlen($tag) > 30) {
                return false;
            }
        }

        return true;
    }
}
