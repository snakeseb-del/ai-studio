<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prompt Builder</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #1a1a1a; color: #fff; }
        .container { display:flex; height:100vh; }
        .sidebar { width:280px; background:#2a2a2a; border-right:1px solid #3a3a3a; padding:16px; overflow-y:auto; }
        .main { flex:1; display:flex; flex-direction:column; }
        .editor { flex:1; padding:20px; display:flex; gap:20px; }
        .prompt-list { flex:0.3; }
        .editor-area { flex:0.7; }
        .templates-area { background:#2a2a2a; padding:16px; border-top:1px solid #3a3a3a; max-height:200px; overflow-y:auto; }
        .btn { padding:8px 16px; background:#6366f1; color:white; border:none; border-radius:4px; cursor:pointer; }
        .btn:hover { background:#4f46e5; }
        textarea { width:100%; height:300px; padding:12px; background:#3a3a3a; color:#fff; border:1px solid #4a4a4a; border-radius:4px; }
        .item { padding:8px; background:#3a3a3a; margin:4px 0; border-radius:4px; cursor:pointer; }
        .item:hover { background:#4a4a4a; }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <button class="btn" onclick="createNewPrompt()">+ New Prompt</button>
            <div id="promptList" style="margin-top:16px;"></div>
        </div>
        <div class="main">
            <div class="editor">
                <div class="prompt-list" style="flex:0.2;">
                    <h3>Templates</h3>
                    <div id="templates"></div>
                </div>
                <div class="editor-area">
                    <input id="title" placeholder="Prompt Title..." style="width:100%; padding:8px; background:#3a3a3a; color:#fff; border:1px solid #4a4a4a; border-radius:4px; margin-bottom:8px;">
                    <textarea id="content" placeholder="Enter prompt content..."></textarea>
                    <div style="margin-top:8px;">
                        <button class="btn" onclick="savePrompt()">Save</button>
                        <button class="btn" style="background:#10b981; margin-left:8px;" onclick="loadPrompts()">Refresh</button>
                    </div>
                </div>
            </div>
            <div class="templates-area">
                <h4>Available Templates</h4>
                <div id="availableTemplates"></div>
            </div>
        </div>
    </div>

    <script>
        const apiBase = '/api/prompt-builder';
        
        async function api(action, params = {}) {
            return fetch(apiBase, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action, ...params })
            }).then(r => r.json());
        }

        async function loadPrompts() {
            const res = await api('list');
            if (res.ok) {
                const html = res.data.map(p => `
                    <div class="item" onclick="loadPrompt('${p.id}')">
                        ${p.title}
                        <small style="display:block; color:#888;">${p.category}</small>
                    </div>
                `).join('');
                document.getElementById('promptList').innerHTML = html || '<p style="color:#888;">No prompts</p>';
            }
        }

        async function createNewPrompt() {
            document.getElementById('title').value = 'New Prompt';
            document.getElementById('content').value = '';
        }

        async function loadPrompt(id) {
            const res = await api('get', { id });
            if (res.ok) {
                document.getElementById('title').value = res.data.title;
                document.getElementById('content').value = res.data.content;
                document.getElementById('title').dataset.id = id;
            }
        }

        async function savePrompt() {
            const title = document.getElementById('title').value;
            const content = document.getElementById('content').value;
            const id = document.getElementById('title').dataset.id;

            if (!title || !content) {
                alert('Title and content required');
                return;
            }

            let res;
            if (id) {
                res = await api('update', { id, content });
            } else {
                res = await api('create', { title, content });
            }

            if (res.ok) {
                alert('Prompt saved!');
                document.getElementById('title').dataset.id = res.data.id;
                loadPrompts();
            } else {
                alert('Error: ' + res.error);
            }
        }

        async function loadTemplates() {
            const res = await api('get-templates');
            if (res.ok) {
                const html = Object.values(res.data).map(t => `
                    <div class="item" onclick="useTemplate('${t.id}')">${t.name}</div>
                `).join('');
                document.getElementById('availableTemplates').innerHTML = html;
            }
        }

        function useTemplate(id) {
            alert('Template: ' + id);
        }

        loadPrompts();
        loadTemplates();
    </script>
</body>
</html>
