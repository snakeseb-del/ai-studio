<?php
namespace AIStudio\Services\AI\Contracts;

interface AIProviderInterface
{
    public function getName(): string;

    public function supportsStreaming(): bool;

    public function generate(array $request): array;

    public function stream(array $request): iterable;
}
