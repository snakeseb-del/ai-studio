<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chat - AI Development Studio</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0084ff;
            --primary-dark: #0066cc;
            --bg-primary: #1a1a1a;
            --bg-secondary: #2a2a2a;
            --bg-tertiary: #3a3a3a;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
            --border: #404040;
            --success: #10b981;
            --warning: #f59e0b;
            --error: #ef4444;
            --accent: #6366f1;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            height: 100vh;
            overflow: hidden;
        }

        .chat-container {
            display: flex;
            height: 100vh;
        }

        /* SIDEBAR */
        .chat-sidebar {
            width: 280px;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-header {
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }

        .new-chat-btn {
            width: 100%;
            padding: 10px 16px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.2s;
        }

        .new-chat-btn:hover {
            background: #4f46e5;
        }

        .conversations-list {
            flex: 1;
            overflow-y: auto;
            padding: 8px;
        }

        .conversation-item {
            padding: 12px;
            margin-bottom: 4px;
            background: var(--bg-tertiary);
            border: 1px solid transparent;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .conversation-item:hover {
            background: var(--bg-primary);
            color: var(--text-primary);
            border-color: var(--border);
        }

        .conversation-item.active {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .conversation-item-star {
            cursor: pointer;
            margin-left: auto;
            font-size: 16px;
        }

        /* MAIN CHAT AREA */
        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--bg-primary);
        }

        .chat-header {
            padding: 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-header-title {
            font-size: 18px;
            font-weight: 600;
        }

        .chat-header-actions {
            display: flex;
            gap: 8px;
        }

        .icon-btn {
            padding: 8px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .icon-btn:hover {
            color: var(--text-primary);
            background: var(--border);
        }

        /* MESSAGES AREA */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .message {
            display: flex;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.user {
            justify-content: flex-end;
        }

        .message-content {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 12px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .message.assistant .message-content {
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border-left: 3px solid var(--accent);
        }

        .message.user .message-content {
            background: var(--accent);
            color: white;
        }

        .empty-chat {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            text-align: center;
        }

        .empty-chat h2 {
            font-size: 24px;
            margin-bottom: 8px;
            color: var(--text-primary);
        }

        /* INPUT AREA */
        .chat-input-area {
            padding: 16px;
            border-top: 1px solid var(--border);
            background: var(--bg-secondary);
        }

        .input-wrapper {
            display: flex;
            gap: 8px;
            align-items: flex-end;
        }

        .input-field {
            flex: 1;
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            color: var(--text-primary);
            padding: 12px 16px;
            border-radius: 24px;
            outline: none;
            transition: border-color 0.2s;
            resize: none;
            max-height: 100px;
            font-family: inherit;
        }

        .input-field:focus {
            border-color: var(--accent);
        }

        .input-field::placeholder {
            color: var(--text-secondary);
        }

        .send-btn {
            padding: 10px 16px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .send-btn:hover:not(:disabled) {
            background: #4f46e5;
        }

        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .send-btn .send-btn-spinner {
            display: none;
            font-size: 18px;
            line-height: 1;
        }

        .send-btn.loading .send-btn-icon {
            display: none;
        }

        .send-btn.loading .send-btn-spinner {
            display: inline-block;
        }

        .message.assistant.pending .message-content {
            opacity: 0.85;
            font-style: italic;
            position: relative;
        }

        .message.assistant.pending .message-content::after {
            content: '⏳';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            opacity: 0.7;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-secondary);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--bg-tertiary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--border);
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            max-width: 500px;
            width: 90%;
        }

        .modal-header {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .modal-subtitle {
            font-size: 14px;
            color: var(--text-secondary);
            margin-top: 8px;
        }

        .modal-input {
            width: 100%;
            padding: 12px;
            background: var(--bg-tertiary);
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 6px;
            margin-bottom: 16px;
            font-family: inherit;
        }

        .modal-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .btn {
            padding: 10px 16px;
            border: 1px solid var(--border);
            background: var(--bg-tertiary);
            color: var(--text-primary);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn.primary {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        .btn:hover {
            background: var(--border);
        }

        .btn.primary:hover {
            background: #4f46e5;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .chat-sidebar {
                width: 240px;
            }

            .message-content {
                max-width: 90%;
            }
        }

        @media (max-width: 600px) {
            .chat-container {
                flex-direction: column;
            }

            .chat-sidebar {
                width: 100%;
                height: 40px;
                flex-direction: row;
                border-right: none;
                border-bottom: 1px solid var(--border);
                overflow-x: auto;
            }

            .sidebar-header {
                border-bottom: none;
                border-right: 1px solid var(--border);
                padding: 8px 12px;
            }

            .conversations-list {
                flex-direction: row;
                padding: 8px;
                flex: 1;
            }

            .conversation-item {
                margin-right: 8px;
                margin-bottom: 0;
                white-space: nowrap;
            }

            .message-content {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="chat-container">
        <!-- SIDEBAR -->
        <div class="chat-sidebar">
            <div class="sidebar-header">
                <button class="new-chat-btn" onclick="createNewChat()">+ Nouvelle conversation</button>
            </div>
            <div class="conversations-list" id="conversationsList">
                <div style="padding: 16px; color: var(--text-secondary); text-align: center;">
                    No conversations yet
                </div>
            </div>
        </div>

        <!-- MAIN CHAT AREA -->
        <div class="chat-main">
            <div class="chat-header">
                <div>
                    <div class="chat-header-title" id="chatTitle">AI Chat</div>
                    <div class="chat-header-settings-status" id="chatSettingsStatus">Paramètres disponibles</div>
                </div>
                <div class="chat-header-actions">
                    <button class="icon-btn" title="Favoriser / Défavoriser" onclick="toggleStar()">⭐</button>
                    <button class="icon-btn" title="Paramètres" onclick="openSettings()">⚙️</button>
                    <button class="icon-btn" title="Supprimer la conversation" onclick="deleteConversation()">🗑️</button>
                </div>
            </div>

            <div class="chat-messages" id="chatMessages">
                <div class="empty-chat">
                    <h2>Bienvenue dans AI Chat</h2>
                    <p>Créez une nouvelle conversation ou sélectionnez-en une dans la barre latérale.</p>
                </div>
            </div>

            <div class="chat-input-area">
                <div class="input-wrapper">
                    <textarea class="input-field" id="messageInput" placeholder="Type your message..." rows="1"></textarea>
                    <button class="send-btn" id="sendBtn" onclick="sendMessage()" title="Send">
                        <span class="send-btn-icon">➤</span>
                        <span class="send-btn-spinner" aria-hidden="true">⏳</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: NEW CHAT -->
    <div class="modal" id="newChatModal">
        <div class="modal-content">
            <div class="modal-header">New Conversation</div>
            <input class="modal-input" id="chatTitleInput" placeholder="Conversation title...">
            <select class="modal-input" id="providerSelect">
                <?php foreach ($providers ?? [] as $id => $name): ?>
                    <option value="<?php echo htmlspecialchars($id); ?>" <?php echo ($id === ($default_provider ?? 'ollama')) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="modal-section" id="newChatProviderApiKeySection" style="display:none; margin-top:8px;">
                <div class="modal-label">API Key</div>
                <input class="modal-input" id="newChatProviderApiKey" placeholder="Enter API key for selected provider" />
            </div>
            <select class="modal-input" id="modelSelect">
                <?php foreach ($models ?? [] as $id => $name): ?>
                    <option value="<?php echo htmlspecialchars($id); ?>">
                        <?php echo htmlspecialchars($name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="btn secondary" onclick="openSettings()">Settings</button>
            <div class="modal-actions">
                <button class="btn" onclick="closeModal()">Cancel</button>
                <button class="btn primary" onclick="confirmNewChat()">Create</button>
            </div>
        </div>
    </div>

    <!-- MODAL: SETTINGS -->
    <div class="modal" id="settingsModal">
        <div class="modal-content">
            <div class="modal-header">
                <div>AI Provider Settings</div>
                <div class="modal-subtitle" id="settingsModeLabel">Configure the provider and model for the current conversation or default new conversations.</div>
            </div>
            <select class="modal-input" id="settingsProviderSelect">
                <?php foreach ($providers ?? [] as $id => $name): ?>
                    <option value="<?php echo htmlspecialchars($id); ?>">
                        <?php echo htmlspecialchars($name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select class="modal-input" id="settingsModelSelect">
                <?php foreach ($models ?? [] as $id => $name): ?>
                    <option value="<?php echo htmlspecialchars($id); ?>">
                        <?php echo htmlspecialchars($name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="modal-section" id="providerApiKeySection" style="display:none;">
                <div class="modal-label">API Key</div>
                <input class="modal-input" id="settingsProviderApiKey" placeholder="Enter API key for selected provider" />
                <div class="modal-note">Some providers (e.g. Mistral) require an API key to be set here.</div>
            </div>
            <div class="modal-section" id="ollamaControls" style="display:none;">
                <div class="modal-label">Ollama Terminal</div>
                <div class="modal-button-row">
                    <button class="btn secondary" type="button" onclick="listOllamaModels()">Run ollama list</button>
                    <button class="btn secondary" type="button" onclick="pullOllamaModel()">Pull selected model</button>
                    <button class="btn secondary" type="button" onclick="openOllamaTerminal()">Open Ollama Terminal</button>
                </div>
                <pre class="modal-output" id="ollamaTerminalOutput" aria-live="polite"></pre>
            </div>
            <div class="modal-actions">
                <button class="btn" onclick="closeSettings()">Cancel</button>
                <button class="btn primary" onclick="saveSettings()">Save</button>
            </div>
        </div>
    </div>

    <script>
        const preferredOllamaModels = [
            'qwen2.5-coder:7b',
            'qwen2.5:7b',
            'qwen2.5:13b',
            'qwen3:8b',
            'gpt-4o-mini',
            'gpt-4o'
        ];

        const mistralModels = [
            'mistral-medium',
            'mistral-medium-latest',
            'mistral-large-v1',
            'mistral-instruct-v1'
        ];

        const geminiModels = [
            'gemini-2.0-flash',
            'gemini-2.5-pro',
            'gemini-1.5-flash',
            'gemini-1.5-pro'
        ];

        function choosePreferredOllamaModel(models) {
            if (!Array.isArray(models) || !models.length) {
                return null;
            }
            for (const preferred of preferredOllamaModels) {
                if (models.includes(preferred)) {
                    return preferred;
                }
            }
            return models[0];
        }

        let terminalState = {
            conversations: [],
            currentConversation: null,
            models: <?php echo json_encode($models ?? []); ?>,
            isLoading: false,
            sessionId: localStorage.getItem('ai_chat_session_id') || 'sess_' + Math.random().toString(36).substr(2, 9)
        };
        let isUpdatingOllamaModelSelect = false;

        // Save session ID to localStorage
        localStorage.setItem('ai_chat_session_id', terminalState.sessionId);

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadSavedDefaultSettings();
            setupAutoResize();
            const currentProvider = document.getElementById('providerSelect')?.value;
            if (currentProvider === 'ollama') {
                updateOllamaControlsVisibility();
                listOllamaModels();
            }
            loadConversations();
            renderSettingsStatus();
            const providerInput = document.getElementById('settingsProviderSelect');
            const modelInput = document.getElementById('settingsModelSelect');
            if (providerInput) {
                providerInput.addEventListener('change', function() {
                    updateOllamaControlsVisibility();
                    updateProviderApiKeyVisibility(providerInput.value);
                    ensureModelMatchesProvider(providerInput.value, 'settingsModelSelect');
                    updateModelOptionsForProvider(providerInput.value);
                    if (providerInput.value === 'ollama') {
                        setOllamaOutput('Preparing Ollama terminal...');
                        listOllamaModels();
                    } else {
                        setOllamaOutput('');
                    }
                });
            }
            const mainProviderSelect = document.getElementById('providerSelect');
            if (mainProviderSelect) {
                mainProviderSelect.addEventListener('change', function() {
                    // keep API key visibility in sync when changing provider from the main select
                    updateProviderApiKeyVisibility(mainProviderSelect.value);
                    updateNewChatProviderApiKeyVisibility(mainProviderSelect.value);
                    ensureModelMatchesProvider(mainProviderSelect.value, 'modelSelect');
                    updateModelOptionsForProvider(mainProviderSelect.value);
                    if (mainProviderSelect.value === 'ollama') {
                        updateOllamaControlsVisibility();
                        setOllamaOutput('Preparing Ollama terminal...');
                        listOllamaModels();
                    } else {
                        updateOllamaControlsVisibility();
                        setOllamaOutput('');
                    }
                });
            }
            if (modelInput) {
                modelInput.addEventListener('change', function() {
                    if (isUpdatingOllamaModelSelect) {
                        return;
                    }
                    if (document.getElementById('settingsProviderSelect')?.value === 'ollama') {
                        pullOllamaModel();
                    }
                });
            }
        });

        function setupAutoResize() {
            const input = document.getElementById('messageInput');
            input.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 100) + 'px';
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
        }

        function ensureModelMatchesProvider(provider, modelSelectId) {
            try {
                const sel = document.getElementById(modelSelectId);
                if (!sel) return;
                const current = sel.value || '';
                if (!current) return;
                // Simple compatibility rules: clear model when switching to a provider
                // that clearly doesn't match the model name (e.g. provider 'mistral' but model 'claude-...')
                if ((provider === 'mistral' || provider === 'gemini') && /claude/i.test(current)) {
                    // ensure there's an empty placeholder option to set
                    if (!Array.from(sel.options).some(o => o.value === '')) {
                        const opt = document.createElement('option');
                        opt.value = '';
                        opt.textContent = '-- Select model --';
                        sel.insertBefore(opt, sel.firstChild);
                    }
                    sel.value = '';
                }
                if ((provider === 'claude' || provider === 'anthropic') && (/mistral/i.test(current) || /gemini/i.test(current))) {
                    if (!Array.from(sel.options).some(o => o.value === '')) {
                        const opt = document.createElement('option');
                        opt.value = '';
                        opt.textContent = '-- Select model --';
                        sel.insertBefore(opt, sel.firstChild);
                    }
                    sel.value = '';
                }
            } catch (e) {
                console.warn('ensureModelMatchesProvider failed', e);
            }
        }

        function loadSavedDefaultSettings() {
            const provider = localStorage.getItem('ai_chat_default_provider');
            const model = localStorage.getItem('ai_chat_default_model');
            if (provider && document.getElementById('providerSelect')) {
                document.getElementById('providerSelect').value = provider;
            }
            if (model && document.getElementById('modelSelect')) {
                document.getElementById('modelSelect').value = model;
            } else if (provider === 'ollama' && document.getElementById('modelSelect')) {
                const preferred = choosePreferredOllamaModel(terminalState.models);
                if (preferred) {
                    document.getElementById('modelSelect').value = preferred;
                }
            }
        }

        function applyDefaultSettingsToNewChat() {
            if (document.getElementById('providerSelect')) {
                const provider = localStorage.getItem('ai_chat_default_provider');
                if (provider) {
                    document.getElementById('providerSelect').value = provider;
                }
            }
            if (document.getElementById('modelSelect')) {
                const model = localStorage.getItem('ai_chat_default_model');
                if (model) {
                    document.getElementById('modelSelect').value = model;
                }
            }
        }

        function renderSettingsStatus() {
            const status = document.getElementById('chatSettingsStatus');
            if (!status) {
                return;
            }
            const provider = terminalState.currentConversation?.metadata?.provider || localStorage.getItem('ai_chat_default_provider') || document.getElementById('providerSelect')?.value || 'default';
            const model = terminalState.currentConversation?.model || localStorage.getItem('ai_chat_default_model') || document.getElementById('modelSelect')?.value || 'default';
            status.textContent = `LLM: ${provider} · Model: ${model}`;
        }

        function createNewChat() {
            applyDefaultSettingsToNewChat();
            document.getElementById('newChatModal').classList.add('active');
            document.getElementById('chatTitleInput').focus();
        }

        function closeModal() {
            document.getElementById('newChatModal').classList.remove('active');
        }

        function confirmNewChat() {
            const title = document.getElementById('chatTitleInput').value.trim();
            const provider = document.getElementById('providerSelect').value;
            const model = document.getElementById('modelSelect').value;

            if (!title) {
                alert('Please enter a title');
                return;
            }

            apiCall('create', {
                title: title,
                provider: provider,
                model: model,
                provider_api_key: (function(){ try { const el = document.getElementById('newChatProviderApiKey'); if (el && el.value) { try { localStorage.setItem('ai_provider_api_key_' + provider, el.value); } catch(e){} return el.value; } return localStorage.getItem('ai_provider_api_key_' + provider); } catch(e){ return null; } })()
            }).then(response => {
                if (response.ok) {
                    terminalState.currentConversation = response.data;
                    loadConversations();
                    closeModal();
                    renderChat();
                }
            });
        }

        function loadConversations() {
            apiCall('list', {}).then(response => {
                if (response.ok) {
                    terminalState.conversations = response.data;
                    if (!terminalState.currentConversation && terminalState.conversations.length > 0) {
                        terminalState.currentConversation = terminalState.conversations[0];
                    }
                    renderConversationList();
                    renderChat();
                    renderSettingsStatus();
                }
            });
        }

        function renderConversationList() {
            const list = document.getElementById('conversationsList');
            const conversations = terminalState.conversations || [];

            if (!Array.isArray(conversations) || conversations.length === 0) {
                list.innerHTML = '<div style="padding: 16px; color: var(--text-secondary); text-align: center;">No conversations yet</div>';
                return;
            }

            list.innerHTML = conversations.map(conv => `
                <div class="conversation-item ${terminalState.currentConversation?.id === conv.id ? 'active' : ''}"
                     onclick="selectConversation('${conv.id}')">
                    <span>${escapeHtml(conv.title)}</span>
                    <span class="conversation-item-star" onclick="event.stopPropagation(); toggleConversationStar('${conv.id}')">
                        ${conv.is_starred ? '⭐' : '☆'}
                    </span>
                </div>
            `).join('');
        }

        function selectConversation(id) {
            const conv = terminalState.conversations.find(c => c.id === id);
            if (conv) {
                terminalState.currentConversation = conv;
                renderConversationList();
                renderChat();
                renderSettingsStatus();
            }
        }

        function renderChat() {
            if (!terminalState.currentConversation) {
                renderSettingsStatus();
                return;
            }

            const conv = terminalState.currentConversation;
            document.getElementById('chatTitle').textContent = conv.title;

            const messagesDiv = document.getElementById('chatMessages');
            if (conv.messages.length === 0) {
                messagesDiv.innerHTML = '<div class="empty-chat"><h2>New Conversation</h2><p>Start chatting...</p></div>';
                return;
            }

            messagesDiv.innerHTML = conv.messages.map(msg => `
                <div class="message ${msg.role}">
                    <div class="message-content">${escapeHtml(msg.content)}</div>
                </div>
            `).join('');

            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        function setSendButtonLoading(isLoading) {
            const sendBtn = document.getElementById('sendBtn');
            if (!sendBtn) return;
            sendBtn.classList.toggle('loading', isLoading);
            sendBtn.disabled = isLoading;
            sendBtn.title = isLoading ? 'Envoi en cours…' : 'Send';
        }

        function getProviderApiKey(provider) {
            if (!provider) {
                return null;
            }

            try {
                const currentKey = terminalState.currentConversation?.metadata?.provider_api_key;
                if (currentKey) {
                    return currentKey;
                }
            } catch (e) {
                // ignore
            }

            try {
                return localStorage.getItem('ai_provider_api_key_' + provider) || null;
            } catch (e) {
                return null;
            }
        }

        function normalizeError(error) {
            if (!error) {
                return 'Erreur lors de l’envoi du message.';
            }
            if (typeof error === 'string') {
                return error;
            }
            if (typeof error === 'object') {
                if (error.detail) {
                    return error.detail;
                }
                if (error.error) {
                    return normalizeError(error.error);
                }
                if (error.message) {
                    return error.message;
                }
            }
            try {
                return JSON.stringify(error);
            } catch (e) {
                return String(error);
            }
        }

        function sendMessage() {
            if (terminalState.isLoading) return;

            const input = document.getElementById('messageInput');
            const message = input.value.trim();

            if (!message) {
                return;
            }

            if (!terminalState.currentConversation) {
                alert('Veuillez sélectionner ou créer une conversation avant d’envoyer un message.');
                return;
            }

            const provider = terminalState.currentConversation.metadata?.provider || document.getElementById('providerSelect')?.value;
            let model = terminalState.currentConversation.model || document.getElementById('modelSelect')?.value || localStorage.getItem('ai_chat_default_model') || null;
            if (typeof model === 'string' && model.trim() === '') {
                model = null;
            }
            const providerApiKey = getProviderApiKey(provider);

            const userMessage = {
                id: `msg_${Date.now()}_user`,
                role: 'user',
                content: message,
                created_at: new Date().toISOString(),
                metadata: [],
                edited: false,
                tokens_used: Math.ceil(message.length * 0.25)
            };

            const placeholderMessage = {
                id: `msg_${Date.now()}_assistant`,
                role: 'assistant',
                content: 'Analyse en cours...',
                created_at: new Date().toISOString(),
                metadata: { pending: true },
                edited: false,
                tokens_used: 0,
                pending: true
            };

            terminalState.currentConversation.messages = terminalState.currentConversation.messages || [];
            terminalState.currentConversation.messages.push(userMessage, placeholderMessage);
            renderChat();

            terminalState.isLoading = true;
            setSendButtonLoading(true);
            input.value = '';
            input.style.height = 'auto';

            apiCall('add-message', {
                conversation_id: terminalState.currentConversation.id,
                role: 'user',
                content: message,
                provider: provider,
                model: model,
                provider_api_key: providerApiKey
            }).then(response => {
                const placeholderIndex = terminalState.currentConversation.messages.findIndex(m => m.id === placeholderMessage.id);
                if (response.ok) {
                    if (placeholderIndex !== -1) {
                        terminalState.currentConversation.messages[placeholderIndex] = response.conversation.messages.slice(-1)[0];
                    }
                    terminalState.currentConversation = response.conversation;
                    renderChat();
                } else {
                    if (placeholderIndex !== -1) {
                        terminalState.currentConversation.messages[placeholderIndex].content = 'Erreur de réponse AI';
                        terminalState.currentConversation.messages[placeholderIndex].metadata.pending = false;
                    }
                    renderChat();
                    const errorMsg = normalizeError(response.error);
                    alert(errorMsg);
                    console.error('sendMessage error', response);
                }
            }).catch(error => {
                const placeholderIndex = terminalState.currentConversation.messages.findIndex(m => m.id === placeholderMessage.id);
                if (placeholderIndex !== -1) {
                    terminalState.currentConversation.messages[placeholderIndex].content = 'Erreur de communication avec le serveur.';
                    terminalState.currentConversation.messages[placeholderIndex].metadata.pending = false;
                }
                renderChat();
                alert('Erreur de communication avec le serveur: ' + (error.message || normalizeError(error)));
                console.error('sendMessage catch', error);
            }).finally(() => {
                terminalState.isLoading = false;
                setSendButtonLoading(false);
            });
        }

        function toggleStar() {
            if (!terminalState.currentConversation) return;

            const action = terminalState.currentConversation.is_starred ? 'unstar' : 'star';
            apiCall(action, {
                conversation_id: terminalState.currentConversation.id
            }).then(response => {
                if (response.ok) {
                    terminalState.currentConversation = response.data;
                    loadConversations();
                }
            });
        }

        function toggleConversationStar(id) {
            const conv = terminalState.conversations.find(c => c.id === id);
            if (!conv) return;

            const action = conv.is_starred ? 'unstar' : 'star';
            apiCall(action, { conversation_id: id }).then(response => {
                if (response.ok) {
                    loadConversations();
                }
            });
        }

        function deleteConversation() {
            if (!terminalState.currentConversation) return;
            if (!confirm('Supprimer cette conversation ? Cette action est irréversible.')) return;
            const id = terminalState.currentConversation.id;
            apiCall('delete', { conversation_id: id }).then(response => {
                if (response.ok) {
                    // reload conversations from server and pick the first available
                    loadConversations();
                    terminalState.currentConversation = null;
                    renderChat();
                } else {
                    alert(response.error || 'Failed to delete conversation');
                }
            }).catch(err => {
                console.error('deleteConversation error', err);
                alert('Erreur lors de la suppression de la conversation.');
            });
        }

        function openSettings() {
            const providerSelect = document.getElementById('settingsProviderSelect');
            const modelSelect = document.getElementById('settingsModelSelect');
            const modeLabel = document.getElementById('settingsModeLabel');

            if (!providerSelect || !modelSelect || !modeLabel) {
                return;
            }

            if (terminalState.currentConversation) {
                providerSelect.value = terminalState.currentConversation.metadata?.provider || document.getElementById('providerSelect')?.value;
                modelSelect.value = terminalState.currentConversation.model || document.getElementById('modelSelect')?.value;
                modeLabel.textContent = 'Conversation Settings';
            } else {
                providerSelect.value = localStorage.getItem('ai_chat_default_provider') || document.getElementById('providerSelect')?.value;
                modelSelect.value = localStorage.getItem('ai_chat_default_model') || document.getElementById('modelSelect')?.value;
                modeLabel.textContent = 'Default Settings for New Conversations';
            }
            // ensure model options reflect selected provider (e.g. show Mistral models)
            try {
                updateModelOptionsForProvider(providerSelect.value);
                ensureModelMatchesProvider(providerSelect.value, 'settingsModelSelect');
            } catch (e) {
                console.warn('openSettings: failed to update model options', e);
            }

            updateOllamaControlsVisibility();
            updateProviderApiKeyVisibility(providerSelect.value);
            if (providerSelect.value === 'ollama') {
                setOllamaOutput('Preparing Ollama terminal...');
                listOllamaModels();
            }

            document.getElementById('settingsModal').classList.add('active');
        }

        function saveSettings() {
            const provider = document.getElementById('settingsProviderSelect').value;
            const modelRaw = document.getElementById('settingsModelSelect').value;
            const model = modelRaw || null; // send null when empty so server doesn't overwrite existing model

            if (terminalState.currentConversation) {
                const apiKeyToSend = document.getElementById('settingsProviderApiKey')?.value || null;
                const updateParams = {
                    conversation_id: terminalState.currentConversation.id,
                    provider: provider,
                    model: model
                };
                if (apiKeyToSend) updateParams.provider_api_key = apiKeyToSend;

                apiCall('update-settings', updateParams).then(response => {
                    if (response.ok) {
                        // refresh conversations from server to ensure consistent state
                        loadConversations();
                        // persist these settings as defaults as well
                        try {
                            localStorage.setItem('ai_chat_default_provider', provider);
                            localStorage.setItem('ai_chat_default_model', model);
                        } catch (e) {
                            console.warn('Unable to persist defaults to localStorage', e);
                        }
                        // persist provider API key if provided
                        try {
                            const apiKey = document.getElementById('settingsProviderApiKey')?.value;
                            if (apiKey) {
                                localStorage.setItem('ai_provider_api_key_' + provider, apiKey);
                            } else {
                                localStorage.removeItem('ai_provider_api_key_' + provider);
                            }
                        } catch (e) {
                            console.warn('Unable to persist provider API key', e);
                        }

                        if (document.getElementById('providerSelect')) {
                            document.getElementById('providerSelect').value = provider;
                        }
                        if (document.getElementById('modelSelect')) {
                            document.getElementById('modelSelect').value = model;
                        }
                        renderSettingsStatus();
                        closeSettings();
                    } else {
                        alert(response.error || 'Failed to save settings');
                    }
                });
                return;
            }

            localStorage.setItem('ai_chat_default_provider', provider);
            localStorage.setItem('ai_chat_default_model', model);
            try {
                const apiKey = document.getElementById('settingsProviderApiKey')?.value;
                if (apiKey) {
                    localStorage.setItem('ai_provider_api_key_' + provider, apiKey);
                } else {
                    localStorage.removeItem('ai_provider_api_key_' + provider);
                }
            } catch (e) {
                console.warn('Unable to persist provider API key', e);
            }
            if (document.getElementById('providerSelect')) {
                document.getElementById('providerSelect').value = provider;
            }
            if (document.getElementById('modelSelect')) {
                document.getElementById('modelSelect').value = model;
            }
            renderSettingsStatus();
            closeSettings();
        }

        function closeSettings() {
            document.getElementById('settingsModal').classList.remove('active');
        }

        function getAbsoluteUrl(path) {
            try {
                const base = document.baseURI || window.location.href;
                return new URL(path, base).toString();
            } catch (error) {
                if (window.location.origin && window.location.origin !== 'null') {
                    return `${window.location.origin}${path}`;
                }
                return path;
            }
        }

        async function terminalApiCall(action, params = {}) {
            const body = new URLSearchParams({ action, ...params });
            const response = await fetch(getAbsoluteUrl('/api/terminal'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body
            });
            return response.ok ? response.json() : { ok: false, error: `HTTP ${response.status}` };
        }

        async function ensureOllamaTerminalSession() {
            const storedSession = localStorage.getItem('ollama_terminal_session_id');
            if (storedSession) {
                const verify = await terminalApiCall('get-session', { session_id: storedSession });
                if (verify.ok && verify.session) {
                    return storedSession;
                }
            }

            const result = await terminalApiCall('create-session', { label: 'Ollama' });
            if (result.ok && result.session?.id) {
                localStorage.setItem('ollama_terminal_session_id', result.session.id);
                return result.session.id;
            }

            return null;
        }

        function updateOllamaControlsVisibility() {
            const provider = document.getElementById('settingsProviderSelect')?.value;
            const controls = document.getElementById('ollamaControls');
            if (!controls) {
                return;
            }
            controls.style.display = provider === 'ollama' ? 'block' : 'none';
        }

        function updateProviderApiKeyVisibility(provider) {
            const section = document.getElementById('providerApiKeySection');
            const input = document.getElementById('settingsProviderApiKey');
            if (!section || !input) return;
            const providersRequiringKey = ['mistral', 'mistral-cloud', 'gemini'];
            if (providersRequiringKey.includes(provider)) {
                section.style.display = 'block';
                try {
                    const stored = localStorage.getItem('ai_provider_api_key_' + provider);
                    if (stored) input.value = stored;
                } catch (e) {
                    console.warn('Unable to read provider API key from localStorage', e);
                }
            } else {
                section.style.display = 'none';
                input.value = '';
            }
        }

        function updateNewChatProviderApiKeyVisibility(provider) {
            const section = document.getElementById('newChatProviderApiKeySection');
            const input = document.getElementById('newChatProviderApiKey');
            if (!section || !input) return;
            const providersRequiringKey = ['mistral', 'mistral-cloud', 'gemini'];
            if (providersRequiringKey.includes(provider)) {
                section.style.display = 'block';
                try {
                    const stored = localStorage.getItem('ai_provider_api_key_' + provider);
                    if (stored) input.value = stored;
                } catch (e) {
                    console.warn('Unable to read provider API key from localStorage', e);
                }
            } else {
                section.style.display = 'none';
                input.value = '';
            }
        }

        function setOllamaOutput(text) {
            const output = document.getElementById('ollamaTerminalOutput');
            if (output) {
                output.textContent = text || '';
            }
        }

        function parseOllamaListOutput(output) {
            const lines = output.split(/\r?\n/).map(line => line.trim()).filter(line => line !== '');
            const models = [];
            for (const line of lines) {
                if (/^(NAME|MODEL|DESCRIPTION|TYPE|SIZE|STATUS)$/i.test(line)) {
                    continue;
                }
                if (/^(Available models|No models|Installed models)/i.test(line)) {
                    continue;
                }
                const parts = line.split(/\s+/);
                if (parts.length > 0 && parts[0] !== '---' && !parts[0].startsWith('#')) {
                    models.push(parts[0]);
                }
            }
            return Array.from(new Set(models));
        }

        function updateOllamaModelOptions(models) {
            if (!Array.isArray(models) || !models.length) {
                return;
            }

            const modelSelect = document.getElementById('settingsModelSelect');
            const newSelect = document.getElementById('modelSelect');
            const preferred = choosePreferredOllamaModel(models);
            isUpdatingOllamaModelSelect = true;
            if (modelSelect) {
                const current = modelSelect.value;
                modelSelect.innerHTML = models.map(m => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join('');
                modelSelect.value = models.includes(current)
                    ? current
                    : preferred;
            }
            if (newSelect) {
                const current = newSelect.value;
                newSelect.innerHTML = models.map(m => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join('');
                newSelect.value = models.includes(current)
                    ? current
                    : preferred;
            }
            isUpdatingOllamaModelSelect = false;
        }

        function updateModelOptionsForProvider(provider) {
            try {
                let models = [];
                if (provider === 'mistral') {
                    models = mistralModels;
                } else if (provider === 'gemini') {
                    models = geminiModels;
                } else if (provider === 'ollama') {
                    // use terminalState.models (ollama list) or fall back to current select options
                    models = Array.isArray(terminalState.models) ? terminalState.models : [];
                } else {
                    // default models from server-side `models` object
                    models = Object.keys(terminalState.models || {});
                }

                const settingsSelect = document.getElementById('settingsModelSelect');
                const mainSelect = document.getElementById('modelSelect');
                if (settingsSelect) {
                    const current = settingsSelect.value;
                    settingsSelect.innerHTML = models.map(m => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join('');
                    settingsSelect.value = models.includes(current) ? current : (models[0] || '');
                }
                if (mainSelect) {
                    const current2 = mainSelect.value;
                    mainSelect.innerHTML = models.map(m => `<option value="${escapeHtml(m)}">${escapeHtml(m)}</option>`).join('');
                    mainSelect.value = models.includes(current2) ? current2 : (models[0] || '');
                }
            } catch (e) {
                console.warn('updateModelOptionsForProvider failed', e);
            }
        }

        async function listOllamaModels() {
            setOllamaOutput('Running ollama list...');
            const sessionId = await ensureOllamaTerminalSession();
            if (!sessionId) {
                setOllamaOutput('Unable to create or restore Ollama terminal session.');
                return;
            }

            const result = await terminalApiCall('execute', {
                session_id: sessionId,
                command: 'ollama list',
                timeout: 120
            });

            if (!result.ok) {
                setOllamaOutput(`Error running ollama list: ${result.error || 'unknown error'}`);
                return;
            }

            const output = await terminalApiCall('output', { process_id: result.process_id });
            const combined = [output.stdout || '', output.stderr || ''].filter(Boolean).join('\n').trim();
            setOllamaOutput(combined || 'No output from ollama list.');

            const models = parseOllamaListOutput(combined);
            if (models.length) {
                updateOllamaModelOptions(models);
            }
        }

        async function pullOllamaModel() {
            const provider = document.getElementById('settingsProviderSelect')?.value;
            if (provider !== 'ollama') {
                return;
            }

            const model = document.getElementById('settingsModelSelect')?.value;
            if (!model) {
                setOllamaOutput('Aucun modèle Ollama sélectionné.');
                return;
            }

            setOllamaOutput(`Running ollama pull ${model}...`);
            const sessionId = await ensureOllamaTerminalSession();
            if (!sessionId) {
                setOllamaOutput('Unable to create or restore Ollama terminal session.');
                return;
            }

            const result = await terminalApiCall('execute', {
                session_id: sessionId,
                command: `ollama pull ${JSON.stringify(model)}`,
                timeout: 600
            });

            if (!result.ok) {
                setOllamaOutput(`Error running ollama pull: ${result.error || 'unknown error'}`);
                return;
            }

            const output = await terminalApiCall('output', { process_id: result.process_id });
            const combined = [output.stdout || '', output.stderr || ''].filter(Boolean).join('\n').trim();
            setOllamaOutput(combined || `Ollama pull ${model} finished.`);
        }

        async function openOllamaTerminal() {
            setOllamaOutput('Opening Ollama terminal...');
            const newWindow = window.open('', '_blank');
            if (!newWindow) {
                setOllamaOutput('Popup blocked: please allow popups for this site.');
                return;
            }

            const sessionId = await ensureOllamaTerminalSession();
            if (!sessionId) {
                setOllamaOutput('Unable to create or restore Ollama terminal session.');
                newWindow.close();
                return;
            }

            newWindow.location.href = `/terminal?session_id=${encodeURIComponent(sessionId)}`;
        }

        function apiCall(action, params) {
            return fetch(getAbsoluteUrl('/api/ai-chat'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ 
                    action, 
                    session_id: terminalState.sessionId,
                    ...params 
                })
            }).then(async r => {
                const text = await r.text();
                try {
                    const json = JSON.parse(text);
                    return json;
                } catch (error) {
                    return {
                        ok: false,
                        error: `Invalid JSON response from server (${r.status}): ${text.replace(/\s+/g, ' ').slice(0, 500)}`
                    };
                }
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>
