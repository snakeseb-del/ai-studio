<?php
namespace AIStudio\Modules\AiChat\Services;

use AIStudio\Services\Logger;
use AIStudio\Modules\AiChat\Repository;

class ChatService
{
    private ?Logger $logger;

    public function __construct(
        private Repository $repository,
        private MessageValidationService $validator,
        private ContextService $contextService,
        private MessageTransformService $transformer,
        ?Logger $logger = null
    ) {
        $this->logger = $logger;
    }

    public function createConversation(?string $title = null, ?string $model = null, ?array $metadata = null): array
    {
        try {
            $conversation = [
                'id' => $this->generateId(),
                'title' => $title ?? 'New Conversation',
                'model' => $model ?? 'claude-3-5-sonnet',
                'created_at' => date('c'),
                'updated_at' => date('c'),
                'messages' => [],
                'metadata' => $metadata ?? [],
                'is_starred' => false,
                'is_archived' => false,
                'folder' => 'inbox'
            ];

            $this->repository->saveConversation($conversation);
            $this->logger?->info("Conversation created: {$conversation['id']}");

            return ['ok' => true, 'data' => $conversation];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to create conversation: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function getConversation(string $conversationId): array
    {
        try {
            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }
            return ['ok' => true, 'data' => $conversation];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to get conversation: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function listConversations(?string $folder = null, ?array $filters = null): array
    {
        try {
            $conversations = $this->repository->listConversations();

            if ($folder) {
                $conversations = array_filter($conversations, 
                    fn($c) => ($c['folder'] ?? 'inbox') === $folder
                );
            }

            if ($filters) {
                if ($filters['starred'] ?? false) {
                    $conversations = array_filter($conversations, 
                        fn($c) => $c['is_starred'] ?? false
                    );
                }
                if ($filters['archived'] ?? false) {
                    $conversations = array_filter($conversations, 
                        fn($c) => $c['is_archived'] ?? false
                    );
                }
            }

            usort($conversations, fn($a, $b) => 
                strtotime($b['updated_at']) - strtotime($a['updated_at'])
            );

            return ['ok' => true, 'data' => $conversations];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to list conversations: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function addMessage(string $conversationId, string $role, string $content, ?array $metadata = null): array
    {
        try {
            $validation = $this->validator->validate($role, $content);
            if (!$validation['ok']) {
                return $validation;
            }

            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }

            $message = [
                'id' => $this->generateId(),
                'role' => $role,
                'content' => $content,
                'created_at' => date('c'),
                'metadata' => $metadata ?? [],
                'edited' => false,
                'tokens_used' => $this->transformer->countTokens($content)
            ];

            $conversation['messages'][] = $message;
            $conversation['updated_at'] = date('c');

            $this->repository->saveConversation($conversation);
            $this->logger?->info("Message added to {$conversationId}: {$message['id']}");

            return ['ok' => true, 'data' => $message, 'conversation' => $conversation];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to add message: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function updateMessage(string $conversationId, string $messageId, string $newContent): array
    {
        try {
            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }

            $messageKey = array_search($messageId, array_column($conversation['messages'], 'id'));
            if ($messageKey === false) {
                return ['ok' => false, 'error' => 'Message not found'];
            }

            $conversation['messages'][$messageKey]['content'] = $newContent;
            $conversation['messages'][$messageKey]['edited'] = true;
            $conversation['messages'][$messageKey]['edited_at'] = date('c');
            $conversation['updated_at'] = date('c');

            $this->repository->saveConversation($conversation);
            $this->logger?->info("Message updated: {$messageId}");

            return ['ok' => true, 'data' => $conversation['messages'][$messageKey]];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to update message: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function deleteMessage(string $conversationId, string $messageId): array
    {
        try {
            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }

            $conversation['messages'] = array_filter(
                $conversation['messages'],
                fn($m) => $m['id'] !== $messageId
            );
            
            $this->repository->saveConversation($conversation);
            $this->logger?->info("Message deleted: {$messageId}");

            return ['ok' => true, 'data' => $conversation];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to delete message: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function updateConversationTitle(string $conversationId, string $title): array
    {
        try {
            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }

            $conversation['title'] = $title;
            $conversation['updated_at'] = date('c');
            
            $this->repository->saveConversation($conversation);
            $this->logger?->info("Conversation title updated: {$conversationId}");

            return ['ok' => true, 'data' => $conversation];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to update conversation title: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function starConversation(string $conversationId, bool $starred = true): array
    {
        try {
            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }

            $conversation['is_starred'] = $starred;
            $this->repository->saveConversation($conversation);
            $this->logger?->info("Conversation starred: {$conversationId}");

            return ['ok' => true, 'data' => $conversation];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to star conversation: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function archiveConversation(string $conversationId, bool $archived = true): array
    {
        try {
            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }

            $conversation['is_archived'] = $archived;
            $this->repository->saveConversation($conversation);
            $this->logger?->info("Conversation archived: {$conversationId}");

            return ['ok' => true, 'data' => $conversation];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to archive conversation: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function deleteConversation(string $conversationId): array
    {
        try {
            $this->repository->deleteConversation($conversationId);
            $this->logger?->info("Conversation deleted: {$conversationId}");
            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to delete conversation: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function searchConversations(string $query, ?int $limit = 10): array
    {
        try {
            $conversations = $this->repository->listConversations();
            $results = [];

            foreach ($conversations as $conv) {
                $matchScore = 0;

                if (stripos($conv['title'], $query) !== false) {
                    $matchScore += 2;
                }

                foreach ($conv['messages'] as $msg) {
                    if (stripos($msg['content'], $query) !== false) {
                        $matchScore += 1;
                    }
                }

                if ($matchScore > 0) {
                    $results[] = [
                        'conversation' => $conv,
                        'score' => $matchScore
                    ];
                }
            }

            usort($results, fn($a, $b) => $b['score'] - $a['score']);
            $results = array_slice($results, 0, $limit);

            return ['ok' => true, 'data' => $results];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to search conversations: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function exportConversation(string $conversationId, string $format = 'json'): array
    {
        try {
            $conversation = $this->repository->getConversation($conversationId);
            if (!$conversation) {
                return ['ok' => false, 'error' => 'Conversation not found'];
            }

            $exported = match($format) {
                'json' => json_encode($conversation, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                'markdown' => $this->exportAsMarkdown($conversation),
                'plain' => $this->exportAsPlain($conversation),
                default => json_encode($conversation)
            };

            $this->logger?->info("Conversation exported: {$conversationId} ({$format})");
            return ['ok' => true, 'data' => $exported, 'format' => $format];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to export conversation: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function importConversation(array $data): array
    {
        try {
            $data['id'] = $data['id'] ?? $this->generateId();
            $data['created_at'] = $data['created_at'] ?? date('c');
            $data['updated_at'] = date('c');

            $this->repository->saveConversation($data);
            $this->logger?->info("Conversation imported: {$data['id']}");

            return ['ok' => true, 'data' => $data];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to import conversation: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    private function exportAsMarkdown(array $conversation): string
    {
        $md = "# {$conversation['title']}\n\n";
        $md .= "**Model:** {$conversation['model']}\n";
        $md .= "**Created:** {$conversation['created_at']}\n\n";

        foreach ($conversation['messages'] as $msg) {
            $role = strtoupper($msg['role']);
            $md .= "## {$role}\n\n";
            $md .= "{$msg['content']}\n\n";
        }

        return $md;
    }

    private function exportAsPlain(array $conversation): string
    {
        $text = "{$conversation['title']}\n";
        $text .= str_repeat("=", strlen($conversation['title'])) . "\n\n";

        foreach ($conversation['messages'] as $msg) {
            $role = strtoupper($msg['role']);
            $text .= "[{$role}]\n{$msg['content']}\n\n";
        }

        return $text;
    }

    private function generateId(): string
    {
        return 'conv_' . substr(md5(uniqid(mt_rand(), true)), 0, 12);
    }
}
