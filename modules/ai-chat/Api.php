<?php
namespace AIStudio\Modules\AiChat;

use AIStudio\Modules\AiChat\Services\AIProviderService;

class Api
{
    private ?AIProviderService $providerService;

    public function __construct($chatService = null, ?AIProviderService $providerService = null)
    {
        $this->providerService = $providerService;
    }

    private function getProviderService(): AIProviderService
    {
        if ($this->providerService !== null) {
            return $this->providerService;
        }

        return new AIProviderService(
            new \AIStudio\Services\Logger(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'ai-provider.log')
        );
    }

    private static function getSessionId(array $params = []): string
    {
        // First check if session_id is passed as parameter
        global $_POST, $_GET;
        $passedId = $params['session_id'] ?? $params['sessionId'] ?? $_POST['session_id'] ?? $_GET['session_id'] ?? null;
        if ($passedId) {
            return preg_replace('/[^a-zA-Z0-9_\-]/', '', $passedId);
        }

        // Try to use PHP session if available
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        $id = session_id();
        if ($id) {
            return $id;
        }

        // Fallback to a generated ID based on connection
        return 'default-session';
    }

    private static function getConversationsFile(array $params = []): string
    {
        $dir = __DIR__ . '/../../storage/ai-chat-sessions';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir . DIRECTORY_SEPARATOR . self::getSessionId($params) . '.json';
    }

    private static function loadConversations(array $params = []): array
    {
        $file = self::getConversationsFile($params);
        if (!file_exists($file)) {
            return [];
        }
        $data = @file_get_contents($file);
        return $data ? json_decode($data, true) ?? [] : [];
    }

    private static function saveConversations(array $conversations, array $params = []): void
    {
        $file = self::getConversationsFile($params);
        @file_put_contents($file, json_encode($conversations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function handleAction(string $action, array $params): array
    {
        return match($action) {
            'create' => $this->handleCreate($params),
            'get' => $this->handleGet($params),
            'list' => $this->handleList($params),
            'add-message' => $this->handleAddMessage($params),
            'update-message' => $this->handleUpdateMessage($params),
            'delete-message' => $this->handleDeleteMessage($params),
            'update-title' => $this->handleUpdateTitle($params),
            'update-settings' => $this->handleUpdateSettings($params),
            'star' => $this->handleStar($params),
            'unstar' => $this->handleUnstar($params),
            'archive' => $this->handleArchive($params),
            'unarchive' => $this->handleUnarchive($params),
            'delete' => $this->handleDelete($params),
            'search' => $this->handleSearch($params),
            'export' => $this->handleExport($params),
            'import' => $this->handleImport($params),
            default => ['ok' => false, 'error' => "Unknown action: {$action}"]
        };
    }

    private function handleCreate(array $params): array
    {
        $title = $params['title'] ?? 'New Conversation';
        $model = $params['model'] ?? 'claude-3-5-sonnet';
        $metadata = $params['metadata'] ?? [];
        if (isset($params['provider'])) {
            $metadata['provider'] = $params['provider'];
        }
        if (isset($params['provider_api_key'])) {
            $metadata['provider_api_key'] = $params['provider_api_key'];
        }

        $conversation = [
            'id' => uniqid('conv_'),
            'title' => $title,
            'model' => $model,
            'created_at' => date('c'),
            'updated_at' => date('c'),
            'messages' => [],
            'metadata' => $metadata,
            'is_starred' => false,
            'is_archived' => false,
            'folder' => 'inbox'
        ];

        $conversations = self::loadConversations($params);
        $conversations[$conversation['id']] = $conversation;
        self::saveConversations($conversations, $params);

        return ['ok' => true, 'data' => $conversation];
    }

    private function handleGet(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        if (!$conversationId) {
            return ['ok' => false, 'error' => 'conversation_id required'];
        }

        $conversations = self::loadConversations($params);
        $conversation = $conversations[$conversationId] ?? null;
        if (!$conversation) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        return ['ok' => true, 'data' => $conversation];
    }

    private function handleList(array $params): array
    {
        $conversations = self::loadConversations($params);
        $folder = $params['folder'] ?? null;
        $starred = $params['starred'] ?? false;
        $archived = $params['archived'] ?? false;

        $result = array_values(array_filter($conversations, function($c) use ($folder, $starred, $archived) {
            if ($folder && ($c['folder'] ?? 'inbox') !== $folder) return false;
            if ($starred && !($c['is_starred'] ?? false)) return false;
            if ($archived && !($c['is_archived'] ?? false)) return false;
            return true;
        }));

        usort($result, fn($a, $b) => strtotime($b['updated_at']) - strtotime($a['updated_at']));

        return ['ok' => true, 'data' => $result];
    }

    private function handleAddMessage(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        $role = $params['role'] ?? 'user';
        $content = $params['content'] ?? $params['message'] ?? null;
        $metadata = $params['metadata'] ?? [];

        if (!$conversationId || !$content) {
            return ['ok' => false, 'error' => 'conversation_id and content required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        $message = [
            'id' => uniqid('msg_'),
            'role' => $role,
            'content' => $content,
            'created_at' => date('c'),
            'metadata' => $metadata,
            'edited' => false,
            'tokens_used' => (int)ceil(strlen($content) * 0.25)
        ];

        $conversations[$conversationId]['messages'][] = $message;
        $conversations[$conversationId]['updated_at'] = date('c');

        $provider = $params['provider'] ?? $conversations[$conversationId]['metadata']['provider'] ?? null;
        if ($provider !== null) {
            $conversations[$conversationId]['metadata']['provider'] = $provider;
        }
        if (isset($params['provider_api_key'])) {
            $conversations[$conversationId]['metadata']['provider_api_key'] = $params['provider_api_key'];
        }

        $model = $params['model'] ?? $conversations[$conversationId]['model'] ?? null;
        if ($model !== null && $model !== $conversations[$conversationId]['model']) {
            $conversations[$conversationId]['model'] = $model;
        }

        self::saveConversations($conversations, $params);

        $providerRequest = [
            'messages' => $conversations[$conversationId]['messages'],
            'provider' => $provider,
            'model' => $model,
            'conversation_id' => $conversationId,
            // merge conversation metadata (which may contain provider_api_key) with any explicit params
            'metadata' => array_merge($conversations[$conversationId]['metadata'] ?? [], $params['metadata'] ?? []),
        ];

        $providerResponse = $this->getProviderService()->generate($providerRequest);
        if (!$providerResponse['ok']) {
            return [
                'ok' => false,
                'error' => $providerResponse['error'] ?? 'AI generation failed',
                'provider' => $params['provider'] ?? null,
                'model' => $params['model'] ?? null,
                'conversation' => $conversations[$conversationId],
                'provider_error_status' => $providerResponse['status'] ?? null,
                'provider_error_body' => is_string($providerResponse['body'] ?? null) ? substr($providerResponse['body'], 0, 2000) : $providerResponse['body'] ?? null,
            ];
        }

        $assistantMessage = [
            'id' => uniqid('msg_'),
            'role' => 'assistant',
            'content' => $providerResponse['text'] ?? '',
            'created_at' => date('c'),
            'metadata' => [
                'provider' => $params['provider'] ?? null,
                'model' => $params['model'] ?? null,
                'provider_meta' => $providerResponse['meta'] ?? [],
            ],
            'edited' => false,
            'tokens_used' => isset($providerResponse['text']) ? (int)ceil(strlen($providerResponse['text']) * 0.25) : 0,
        ];

        $conversations[$conversationId]['messages'][] = $assistantMessage;
        $conversations[$conversationId]['updated_at'] = date('c');
        self::saveConversations($conversations, $params);

        return [
            'ok' => true,
            'data' => $assistantMessage,
            'conversation' => $conversations[$conversationId],
        ];
    }

    private function handleUpdateMessage(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        $messageId = $params['message_id'] ?? null;
        $content = $params['content'] ?? $params['message'] ?? null;

        if (!$conversationId || !$messageId || !$content) {
            return ['ok' => false, 'error' => 'conversation_id, message_id and content required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        $messages = &$conversations[$conversationId]['messages'];
        foreach ($messages as &$message) {
            if ($message['id'] === $messageId) {
                $message['content'] = $content;
                $message['edited'] = true;
                $message['edited_at'] = date('c');
                $conversations[$conversationId]['updated_at'] = date('c');
                self::saveConversations($conversations, $params);
                return ['ok' => true, 'data' => $message];
            }
        }

        return ['ok' => false, 'error' => 'Message not found'];
    }

    private function handleDeleteMessage(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        $messageId = $params['message_id'] ?? null;

        if (!$conversationId || !$messageId) {
            return ['ok' => false, 'error' => 'conversation_id and message_id required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        $conversations[$conversationId]['messages'] = array_values(array_filter(
            $conversations[$conversationId]['messages'],
            fn($m) => $m['id'] !== $messageId
        ));
        $conversations[$conversationId]['updated_at'] = date('c');
        self::saveConversations($conversations, $params);

        return ['ok' => true, 'data' => $conversations[$conversationId]];
    }

    private function handleUpdateTitle(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        $title = $params['title'] ?? null;

        if (!$conversationId || !$title) {
            return ['ok' => false, 'error' => 'conversation_id and title required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        $conversations[$conversationId]['title'] = $title;
        $conversations[$conversationId]['updated_at'] = date('c');
        self::saveConversations($conversations, $params);

        return ['ok' => true, 'data' => $conversations[$conversationId]];
    }

    private function handleUpdateSettings(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        $provider = $params['provider'] ?? null;
        $model = $params['model'] ?? null;

        if (!$conversationId) {
            return ['ok' => false, 'error' => 'conversation_id required'];
        }

        if ($provider === null && $model === null) {
            return ['ok' => false, 'error' => 'provider or model required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        if ($provider !== null) {
            $conversations[$conversationId]['metadata']['provider'] = $provider;
        }
        if (isset($params['provider_api_key'])) {
            $conversations[$conversationId]['metadata']['provider_api_key'] = $params['provider_api_key'];
        }
        if ($model !== null) {
            $conversations[$conversationId]['model'] = $model;
        }

        $conversations[$conversationId]['updated_at'] = date('c');
        self::saveConversations($conversations, $params);

        return ['ok' => true, 'data' => $conversations[$conversationId]];
    }

    private function handleStar(array $params): array
    {
        return $this->updateConversationFlag($params, 'is_starred', true);
    }

    private function handleUnstar(array $params): array
    {
        return $this->updateConversationFlag($params, 'is_starred', false);
    }

    private function handleArchive(array $params): array
    {
        return $this->updateConversationFlag($params, 'is_archived', true);
    }

    private function handleUnarchive(array $params): array
    {
        return $this->updateConversationFlag($params, 'is_archived', false);
    }

    private function updateConversationFlag(array $params, string $flag, bool $value): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        if (!$conversationId) {
            return ['ok' => false, 'error' => 'conversation_id required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        $conversations[$conversationId][$flag] = $value;
        $conversations[$conversationId]['updated_at'] = date('c');
        self::saveConversations($conversations, $params);

        return ['ok' => true, 'data' => $conversations[$conversationId]];
    }

    private function handleDelete(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        if (!$conversationId) {
            return ['ok' => false, 'error' => 'conversation_id required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        unset($conversations[$conversationId]);
        self::saveConversations($conversations, $params);

        return ['ok' => true];
    }

    private function handleSearch(array $params): array
    {
        $query = $params['query'] ?? $params['search'] ?? null;
        $limit = (int)($params['limit'] ?? 10);

        if (!$query) {
            return ['ok' => false, 'error' => 'query required'];
        }

        $conversations = self::loadConversations($params);
        $results = [];

        foreach ($conversations as $conv) {
            $score = 0;
            if (stripos($conv['title'] ?? '', $query) !== false) {
                $score += 2;
            }
            foreach ($conv['messages'] as $msg) {
                if (stripos($msg['content'] ?? '', $query) !== false) {
                    $score += 1;
                }
            }
            if ($score > 0) {
                $results[] = ['conversation' => $conv, 'score' => $score];
            }
        }

        usort($results, fn($a, $b) => $b['score'] - $a['score']);
        $results = array_slice($results, 0, $limit);

        return ['ok' => true, 'data' => $results];
    }

    private function handleExport(array $params): array
    {
        $conversationId = $params['conversation_id'] ?? $params['id'] ?? null;
        $format = $params['format'] ?? 'json';

        if (!$conversationId) {
            return ['ok' => false, 'error' => 'conversation_id required'];
        }

        $conversations = self::loadConversations($params);
        if (!isset($conversations[$conversationId])) {
            return ['ok' => false, 'error' => 'Conversation not found'];
        }

        $conversation = $conversations[$conversationId];
        return ['ok' => true, 'data' => $this->exportConversation($conversation, $format), 'format' => $format];
    }

    private function exportConversation(array $conversation, string $format): string
    {
        return match ($format) {
            'markdown' => $this->exportAsMarkdown($conversation),
            'plain' => $this->exportAsPlain($conversation),
            default => json_encode($conversation, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        };
    }

    private function exportAsMarkdown(array $conversation): string
    {
        $lines = ["# {$conversation['title']}", "", "**Model:** {$conversation['model']}", ""]; 
        foreach ($conversation['messages'] as $message) {
            $lines[] = "**{$message['role']}**: {$message['content']}";
            $lines[] = "";
        }
        return implode("\n", $lines);
    }

    private function exportAsPlain(array $conversation): string
    {
        $output = "Conversation: {$conversation['title']}\nModel: {$conversation['model']}\n\n";
        foreach ($conversation['messages'] as $message) {
            $output .= strtoupper($message['role']) . ": {$message['content']}\n";
        }
        return $output;
    }

    private function handleImport(array $params): array
    {
        $data = $params['data'] ?? null;

        if (!$data) {
            return ['ok' => false, 'error' => 'data required'];
        }

        if (is_string($data)) {
            $data = json_decode($data, true);
        }

        if (!is_array($data)) {
            return ['ok' => false, 'error' => 'Invalid data format'];
        }

        $conversation = [
            'id' => $data['id'] ?? uniqid('conv_'),
            'title' => $data['title'] ?? 'Imported Conversation',
            'model' => $data['model'] ?? 'claude-3-5-sonnet',
            'created_at' => $data['created_at'] ?? date('c'),
            'updated_at' => date('c'),
            'messages' => $data['messages'] ?? [],
            'metadata' => $data['metadata'] ?? [],
            'is_starred' => $data['is_starred'] ?? false,
            'is_archived' => $data['is_archived'] ?? false,
            'folder' => $data['folder'] ?? 'inbox',
        ];

        $conversations = self::loadConversations($params);
        $conversations[$conversation['id']] = $conversation;
        self::saveConversations($conversations, $params);

        return ['ok' => true, 'data' => $conversation];
    }
}
