<?php
// Modern terminal interface for AI Studio
$data = $data ?? [];
$sessions = $data['sessions'] ?? [];
$defaultCwd = htmlspecialchars($data['default_cwd'] ?? '');
$shells = $data['shells'] ?? [];
$config = $data['config'] ?? [];

// JSON encode for JS
$sessionsJson = json_encode($sessions);
$shellsJson = json_encode($shells);
$configJson = json_encode($config);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Studio Terminal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --color-primary: #0d47a1;
            --color-secondary: #1a237e;
            --color-success: #2e7d32;
            --color-warning: #f57c00;
            --color-error: #c62828;
            --color-info: #0277bd;
            
            --bg-dark: #1e1e1e;
            --bg-light: #ffffff;
            --text-dark: #ffffff;
            --text-light: #000000;
            --border-dark: #404040;
            --border-light: #e0e0e0;
            
            --font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            --font-size-base: 13px;
            --font-size-sm: 12px;
            --font-size-lg: 14px;
            
            --spacing-xs: 4px;
            --spacing-sm: 8px;
            --spacing-md: 12px;
            --spacing-lg: 16px;
            --spacing-xl: 20px;
        }

        html.light-theme {
            --bg-dark: #ffffff;
            --bg-light: #f5f5f5;
            --text-dark: #000000;
            --text-light: #ffffff;
            --border-dark: #e0e0e0;
            --border-light: #cccccc;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-dark);
            font-family: var(--font-family);
            font-size: var(--font-size-base);
            line-height: 1.5;
        }

        .terminal-container {
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        .terminal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: var(--spacing-lg);
            background-color: var(--color-primary);
            color: white;
            border-bottom: 1px solid var(--color-secondary);
        }

        .terminal-header h1 {
            font-size: 18px;
            font-weight: 600;
        }

        .terminal-header-actions {
            display: flex;
            gap: var(--spacing-md);
            align-items: center;
        }

        .btn {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: var(--font-size-base);
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 4px;
        }

        .terminal-content {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        .terminal-sidebar {
            width: 250px;
            background-color: var(--bg-light);
            border-right: 1px solid var(--border-dark);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .sidebar-section {
            border-bottom: 1px solid var(--border-dark);
        }

        .sidebar-header {
            padding: var(--spacing-md);
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.05);
        }

        .sidebar-content {
            padding: var(--spacing-sm);
        }

        .session-item {
            padding: var(--spacing-sm) var(--spacing-md);
            margin: 2px 0;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
        }

        .session-item:hover {
            background-color: rgba(13, 71, 161, 0.1);
        }

        .session-item.active {
            background-color: var(--color-primary);
            color: white;
        }

        .session-item-label {
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .session-item-close {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .session-item:hover .session-item-close {
            opacity: 1;
        }

        .terminal-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .terminal-tabs {
            display: flex;
            background-color: var(--bg-light);
            border-bottom: 1px solid var(--border-dark);
            overflow-x: auto;
            height: 40px;
        }

        .terminal-tab {
            padding: 0 var(--spacing-lg);
            display: flex;
            align-items: center;
            gap: var(--spacing-sm);
            cursor: pointer;
            border-right: 1px solid var(--border-dark);
            white-space: nowrap;
            transition: all 0.2s ease;
            position: relative;
            user-select: none;
        }

        .terminal-tab:hover {
            background-color: rgba(13, 71, 161, 0.05);
        }

        .terminal-tab.active {
            color: var(--color-primary);
            border-bottom: 2px solid var(--color-primary);
            margin-bottom: -1px;
        }

        .terminal-tab-close {
            cursor: pointer;
            opacity: 0.5;
            transition: opacity 0.2s ease;
        }

        .terminal-tab-close:hover {
            opacity: 1;
        }

        .terminal-tab-icon {
            width: 16px;
            height: 16px;
        }

        .terminal-console {
            flex: 1;
            background-color: var(--bg-dark);
            color: var(--text-dark);
            padding: var(--spacing-md);
            overflow-y: auto;
            font-family: var(--font-family);
            font-size: var(--font-size-base);
        }

        .console-line {
            line-height: 1.6;
            margin: 2px 0;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .console-line-prompt {
            color: var(--color-success);
            font-weight: bold;
        }

        .console-line-output {
            color: var(--text-dark);
        }

        .console-line-error {
            color: var(--color-error);
        }

        .console-line-warning {
            color: var(--color-warning);
        }

        .terminal-input-section {
            background-color: var(--bg-light);
            border-top: 1px solid var(--border-dark);
            padding: var(--spacing-md);
            display: flex;
            gap: var(--spacing-sm);
            align-items: center;
        }

        .terminal-prompt {
            color: var(--color-success);
            font-weight: bold;
            white-space: nowrap;
        }

        .terminal-input-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: var(--spacing-xs);
        }

        .terminal-input {
            width: 100%;
            background-color: var(--bg-dark);
            color: var(--text-dark);
            border: 1px solid var(--border-dark);
            padding: var(--spacing-sm);
            border-radius: 4px;
            font-family: var(--font-family);
            font-size: var(--font-size-base);
            outline: none;
            transition: border-color 0.2s ease;
        }

        .terminal-input:focus {
            border-color: var(--color-primary);
        }

        .terminal-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .autocomplete-suggestions {
            position: absolute;
            bottom: 45px;
            background-color: var(--bg-light);
            border: 1px solid var(--border-dark);
            border-radius: 4px;
            max-height: 150px;
            overflow-y: auto;
            min-width: 200px;
            z-index: 1000;
        }

        .autocomplete-item {
            padding: var(--spacing-sm) var(--spacing-md);
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .autocomplete-item:hover,
        .autocomplete-item.selected {
            background-color: rgba(13, 71, 161, 0.1);
        }

        .terminal-cwd {
            font-size: var(--font-size-sm);
            color: rgba(255, 255, 255, 0.7);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 300px;
        }

        .history-panel {
            display: none;
            position: fixed;
            right: 0;
            top: 0;
            width: 300px;
            height: 100vh;
            background-color: var(--bg-light);
            border-left: 1px solid var(--border-dark);
            z-index: 100;
            flex-direction: column;
        }

        .history-panel.active {
            display: flex;
        }

        .history-panel-header {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--border-dark);
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .history-panel-close {
            cursor: pointer;
            font-size: 18px;
            color: var(--color-error);
        }

        .history-panel-tabs {
            display: flex;
            border-bottom: 1px solid var(--border-dark);
            background-color: rgba(0, 0, 0, 0.02);
        }

        .history-panel-tab {
            flex: 1;
            padding: var(--spacing-sm);
            text-align: center;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s ease;
        }

        .history-panel-tab.active {
            border-bottom-color: var(--color-primary);
            color: var(--color-primary);
            font-weight: 600;
        }

        .history-panel-content {
            flex: 1;
            overflow-y: auto;
            padding: var(--spacing-sm);
        }

        .history-item {
            padding: var(--spacing-sm);
            margin: 2px 0;
            background-color: rgba(0, 0, 0, 0.02);
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
            word-break: break-all;
            font-size: var(--font-size-sm);
        }

        .history-item:hover {
            background-color: rgba(13, 71, 161, 0.1);
            transform: translateX(-4px);
        }

        .history-search {
            padding: var(--spacing-sm);
            border-bottom: 1px solid var(--border-dark);
        }

        .history-search input {
            width: 100%;
            padding: var(--spacing-sm);
            border: 1px solid var(--border-dark);
            border-radius: 4px;
            background-color: var(--bg-dark);
            color: var(--text-dark);
            font-size: var(--font-size-sm);
        }

        .loading-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: var(--color-warning);
            border-radius: 50%;
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        @media (max-width: 768px) {
            .terminal-sidebar {
                width: 0;
                display: none;
            }

            .terminal-content {
                flex-direction: column;
            }

            .history-panel {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="terminal-container">
        <div class="terminal-header">
            <h1>⌘ AI Studio Terminal</h1>
            <div class="terminal-header-actions">
                <button class="btn btn-icon" id="btnTheme" title="Basculer le thème">🌙</button>
                <button class="btn btn-icon" id="btnHistory" title="Historique">📜</button>
                <button class="btn btn-icon" id="btnSettings" title="Paramètres">⚙️</button>
            </div>
        </div>

        <div class="terminal-content">
            <div class="terminal-sidebar">
                <div class="sidebar-section">
                    <div class="sidebar-header">
                        Sessions <button class="btn" id="btnNewSession" style="padding: 2px 6px;">+</button>
                    </div>
                    <div class="sidebar-content" id="sessionsList">
                        <!-- Sessions rendered here -->
                    </div>
                </div>

                <div class="sidebar-section" style="flex: 1; overflow-y: auto;">
                    <div class="sidebar-header">Favoris</div>
                    <div class="sidebar-content" id="favoritesList">
                        <!-- Favorites rendered here -->
                    </div>
                </div>
            </div>

            <div class="terminal-main">
                <div class="terminal-tabs" id="terminalTabs">
                    <!-- Tabs rendered here -->
                </div>

                <div class="terminal-console" id="terminalConsole">
                    <!-- Console output rendered here -->
                </div>

                <div class="terminal-input-section">
                    <span class="terminal-prompt">$</span>
                    <div class="terminal-input-wrapper">
                        <div class="terminal-cwd" id="terminalCwd"><?php echo $defaultCwd; ?></div>
                        <div style="position: relative; flex: 1;">
                            <input 
                                type="text" 
                                class="terminal-input" 
                                id="terminalInput" 
                                placeholder="Entrez une commande..."
                                autocomplete="off"
                            />
                            <div class="autocomplete-suggestions" id="autocompleteSuggestions"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="history-panel" id="historyPanel">
            <div class="history-panel-header">
                Historique <span class="history-panel-close" id="btnCloseHistory">×</span>
            </div>
            <div class="history-panel-tabs">
                <div class="history-panel-tab active" data-tab="history">Historique</div>
                <div class="history-panel-tab" data-tab="favorites">Favoris</div>
            </div>
            <div class="history-search">
                <input type="text" id="historySearch" placeholder="Rechercher...">
            </div>
            <div class="history-panel-content" id="historyContent">
                <!-- History items rendered here -->
            </div>
        </div>
    </div>

    <script>
        // Initialize terminal state
        const terminalState = {
            sessions: <?php echo $sessionsJson; ?>,
            currentSessionId: null,
            currentProcessId: null,
            shells: <?php echo $shellsJson; ?>,
            config: <?php echo $configJson; ?>,
            isExecuting: false,
            apiBaseUrl: '/api/terminal',
            historyMode: 'history', // 'history' or 'favorites'
            currentFavorites: [],
            currentHistory: [],
        };

        // Initialize active session
        if (terminalState.sessions.length > 0) {
            terminalState.currentSessionId = terminalState.sessions[0].id;
        }

        const queryParams = new URLSearchParams(window.location.search);
        const requestedSessionId = queryParams.get('session_id') || queryParams.get('sessionId');
        if (requestedSessionId) {
            const requestedSession = terminalState.sessions.find(s => s.id === requestedSessionId);
            if (requestedSession) {
                terminalState.currentSessionId = requestedSessionId;
                terminalState.sessions = terminalState.sessions.map(s => ({
                    ...s,
                    active: s.id === requestedSessionId
                }));
            }
        }

        // API caller
        async function apiCall(action, params = {}) {
            try {
                const response = await fetch(terminalState.apiBaseUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new URLSearchParams({
                        action,
                        ...params,
                    }),
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                return await response.json();
            } catch (error) {
                console.error('API error:', action, error);
                return { ok: false, error: error.message };
            }
        }

        // UI Updates
        function renderSessions() {
            const list = document.getElementById('sessionsList');
            list.innerHTML = '';

            terminalState.sessions.forEach(session => {
                const item = document.createElement('div');
                item.className = 'session-item' + (session.active ? ' active' : '');
                item.innerHTML = `
                    <span class="session-item-label">${escapeHtml(session.label)}</span>
                    <span class="session-item-close">✕</span>
                `;

                item.onclick = () => activateSession(session.id);
                item.querySelector('.session-item-close').onclick = (e) => {
                    e.stopPropagation();
                    closeSession(session.id);
                };

                list.appendChild(item);
            });
        }

        function renderTabs() {
            const tabs = document.getElementById('terminalTabs');
            tabs.innerHTML = '';

            terminalState.sessions.forEach(session => {
                const tab = document.createElement('div');
                tab.className = 'terminal-tab' + (session.active ? ' active' : '');
                tab.innerHTML = `
                    <span class="terminal-tab-icon">📟</span>
                    <span>${escapeHtml(session.label)}</span>
                    <span class="terminal-tab-close">✕</span>
                `;

                tab.onclick = () => activateSession(session.id);
                tab.querySelector('.terminal-tab-close').onclick = (e) => {
                    e.stopPropagation();
                    closeSession(session.id);
                };

                tabs.appendChild(tab);
            });
        }

        function renderFavorites() {
            const list = document.getElementById('favoritesList');
            if (!terminalState.currentFavorites.length) {
                list.innerHTML = '<div style="padding: var(--spacing-md); opacity: 0.5;">Aucun favori</div>';
                return;
            }

            list.innerHTML = '';
            terminalState.currentFavorites.forEach(fav => {
                const item = document.createElement('div');
                item.className = 'session-item';
                item.title = fav;
                item.textContent = fav.substring(0, 30) + (fav.length > 30 ? '...' : '');
                item.onclick = () => {
                    document.getElementById('terminalInput').value = fav;
                    document.getElementById('terminalInput').focus();
                };
                list.appendChild(item);
            });
        }

        function addConsoleOutput(text, type = 'output') {
            const console = document.getElementById('terminalConsole');
            const line = document.createElement('div');
            line.className = 'console-line console-line-' + type;
            line.textContent = text;
            console.appendChild(line);
            console.scrollTop = console.scrollHeight;
        }

        function clearConsole() {
            document.getElementById('terminalConsole').innerHTML = '';
        }

        // Session management
        async function createSession() {
            const label = prompt('Nom de la session:', 'Terminal');
            if (!label) return;

            const result = await apiCall('create-session', { label });
            if (result.ok) {
                terminalState.sessions.push(result.session);
                terminalState.currentSessionId = result.session.id;
                renderSessions();
                renderTabs();
                clearConsole();
                updateCwd();
            }
        }

        async function activateSession(sessionId) {
            const result = await apiCall('activate-session', { session_id: sessionId });
            if (result.ok) {
                terminalState.sessions = terminalState.sessions.map(s => ({
                    ...s,
                    active: s.id === sessionId
                }));
                terminalState.currentSessionId = sessionId;
                renderSessions();
                renderTabs();
                clearConsole();
                updateCwd();
                loadFavorites();
            }
        }

        async function closeSession(sessionId) {
            if (terminalState.sessions.length === 1) {
                alert('Au moins une session doit rester ouverte.');
                return;
            }

            const result = await apiCall('close-session', { session_id: sessionId });
            if (result.ok) {
                terminalState.sessions = terminalState.sessions.filter(s => s.id !== sessionId);
                if (terminalState.currentSessionId === sessionId) {
                    terminalState.currentSessionId = terminalState.sessions[0]?.id;
                }
                renderSessions();
                renderTabs();
                clearConsole();
                updateCwd();
            }
        }

        async function updateCwd() {
            const session = terminalState.sessions.find(s => s.id === terminalState.currentSessionId);
            if (session) {
                document.getElementById('terminalCwd').textContent = session.cwd;
            }
        }

        async function loadFavorites() {
            const result = await apiCall('get-favorites', { session_id: terminalState.currentSessionId });
            if (result.ok) {
                terminalState.currentFavorites = result.favorites || [];
                renderFavorites();
            }
        }

        // Command execution with SSE streaming support
        async function executeCommand(command) {
            if (!terminalState.currentSessionId) {
                addConsoleOutput('Aucune session active.', 'error');
                return;
            }

            if (terminalState.isExecuting) {
                return;
            }

            terminalState.isExecuting = true;
            addConsoleOutput('$ ' + command, 'prompt');

            const result = await apiCall('execute', {
                session_id: terminalState.currentSessionId,
                command: command,
            });

            if (result.ok) {
                terminalState.currentProcessId = result.process_id;

                // Try SSE streaming first, fallback to polling if not available
                const sseAvailable = await trySSEStream(result.process_id);
                
                if (!sseAvailable) {
                    // Fallback to polling
                    let isRunning = true;
                    let lastStdout = '';
                    let lastStderr = '';

                    while (isRunning) {
                        const output = await apiCall('output', { process_id: result.process_id });
                        
                        // Only show new output
                        if (output.stdout && output.stdout.length > lastStdout.length) {
                            const newOutput = output.stdout.substring(lastStdout.length);
                            addConsoleOutput(newOutput, 'output');
                            lastStdout = output.stdout;
                        }
                        
                        if (output.stderr && output.stderr.length > lastStderr.length) {
                            const newError = output.stderr.substring(lastStderr.length);
                            addConsoleOutput(newError, 'error');
                            lastStderr = output.stderr;
                        }

                        if (output.meta?.status === 'completed' || output.meta?.exit_code !== null) {
                            isRunning = false;
                        } else {
                            await new Promise(resolve => setTimeout(resolve, 200));
                        }
                    }
                }
            } else {
                addConsoleOutput('Erreur: ' + (result.error || JSON.stringify(result)), 'error');
            }

            terminalState.isExecuting = false;
            document.getElementById('terminalInput').focus();
        }

        // SSE streaming function
        async function trySSEStream(processId) {
            return new Promise((resolve) => {
                try {
                    const eventSource = new EventSource('/api/terminal/stream/output?process_id=' + encodeURIComponent(processId));
                    let streamStarted = false;

                    eventSource.addEventListener('output', (e) => {
                        streamStarted = true;
                        const data = JSON.parse(e.data);
                        if (data.type === 'stdout') {
                            addConsoleOutput(data.data, 'output');
                        } else if (data.type === 'stderr') {
                            addConsoleOutput(data.data, 'error');
                        }
                    });

                    eventSource.addEventListener('complete', (e) => {
                        eventSource.close();
                        resolve(streamStarted);
                    });

                    eventSource.addEventListener('error', (e) => {
                        eventSource.close();
                        resolve(streamStarted);
                    });

                    // Timeout after 30 seconds
                    setTimeout(() => {
                        eventSource.close();
                        resolve(streamStarted);
                    }, 30000);

                } catch (error) {
                    console.error('SSE error:', error);
                    resolve(false);
                }
            });
        }

        // Event listeners
        document.getElementById('terminalInput').addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !terminalState.isExecuting) {
                const command = e.target.value.trim();
                if (command) {
                    e.target.value = '';
                    executeCommand(command);
                }
            }
        });

        document.getElementById('btnNewSession').addEventListener('click', createSession);
        document.getElementById('btnHistory').addEventListener('click', () => {
            document.getElementById('historyPanel').classList.toggle('active');
            loadFavorites();
        });

        document.getElementById('btnCloseHistory').addEventListener('click', () => {
            document.getElementById('historyPanel').classList.remove('active');
        });

        document.getElementById('btnTheme').addEventListener('click', () => {
            document.documentElement.classList.toggle('light-theme');
            localStorage.setItem('terminal-theme', document.documentElement.classList.contains('light-theme') ? 'light' : 'dark');
        });

        // Restore theme preference
        if (localStorage.getItem('terminal-theme') === 'light') {
            document.documentElement.classList.add('light-theme');
        }

        // Initialize
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        renderSessions();
        renderTabs();
        loadFavorites();
        updateCwd();

        // Auto-load first session if available
        if (terminalState.sessions.length === 0) {
            createSession();
        }
    </script>
</body>
</html>
