document.addEventListener('DOMContentLoaded', function () {
    const listEl = document.getElementById('agent-list');
    const form = document.getElementById('agent-create-form');
    const feedback = document.getElementById('agent-feedback');
    const nameInput = document.getElementById('agent-name');
    const statusInput = document.getElementById('agent-status');
    const workflowInput = document.getElementById('agent-workflow');
    const idInput = document.getElementById('agent-id');
    const submitButton = document.getElementById('agent-submit');
    const cancelButton = document.getElementById('agent-cancel');

    if (!listEl || !form || !feedback || !nameInput || !statusInput || !workflowInput || !idInput || !submitButton || !cancelButton) {
        return;
    }

    let currentAgentId = '';

    function setFeedback(message, type = 'info') {
        feedback.textContent = message;
        feedback.className = 'feedback ' + type;
    }

    function clearFeedback() {
        feedback.textContent = '';
        feedback.className = 'feedback';
    }

    function renderAgents(agents) {
        if (!Array.isArray(agents) || agents.length === 0) {
            listEl.innerHTML = '<div class="empty">Aucun agent trouvé.</div>';
            return;
        }

        const html = agents.map(agent => {
            const history = Array.isArray(agent.history) ? agent.history : [];
            const historyHtml = history.length ? history.map(h => {
                return `
                    <li class="history-item">
                        <div class="history-meta"><small>${escapeHtml(h.timestamp || '')}</small> — <em>${escapeHtml(h.status || '')}</em></div>
                        <div class="history-task">${escapeHtml(h.task || '')}</div>
                        <div class="history-result">${escapeHtml(h.result || '')}</div>
                    </li>
                `;
            }).join('') : '<li class="history-empty">Aucun historique.</li>';

            return `
                <article class="agent-card" data-id="${escapeHtml(agent.id)}">
                    <div class="agent-card-header">
                        <strong>${escapeHtml(agent.name)}</strong>
                        <span class="agent-status ${escapeHtml(agent.status)}">${escapeHtml(agent.status)}</span>
                    </div>
                    <div class="agent-card-meta">
                        <small>ID: ${escapeHtml(agent.id)}</small>
                        <span>Workflow: ${escapeHtml(agent.workflow || '—')}</span>
                        <span>Dernier run: ${escapeHtml(agent.last_run || 'aucun')}</span>
                    </div>
                    <div class="agent-card-actions">
                        <button type="button" class="run-agent" data-id="${escapeHtml(agent.id)}">Run</button>
                        <button type="button" class="view-history" data-id="${escapeHtml(agent.id)}">Voir l'historique</button>
                        <button type="button" class="edit-agent" data-id="${escapeHtml(agent.id)}">Modifier</button>
                        <button type="button" class="delete-agent" data-id="${escapeHtml(agent.id)}">Supprimer</button>
                    </div>
                    <details class="agent-history">
                        <summary>Historique (${history.length})</summary>
                        <ul class="history-list">
                            ${historyHtml}
                        </ul>
                    </details>
                </article>
            `;
        }).join('');

        listEl.innerHTML = html;
    }

    // Create a simple modal for detailed history
    const modal = document.createElement('div');
    modal.id = 'agent-history-modal';
    modal.style.display = 'none';
    modal.style.position = 'fixed';
    modal.style.left = '0';
    modal.style.top = '0';
    modal.style.width = '100%';
    modal.style.height = '100%';
    modal.style.background = 'rgba(0,0,0,0.4)';
    modal.style.zIndex = '9999';
    modal.innerHTML = `
        <div class="modal-content" style="background:#fff;max-width:800px;margin:6% auto;padding:20px;border-radius:6px;position:relative;">
            <button id="modal-close" class="modal-close" aria-label="Fermer la modale">✕</button>
            <h3 id="modal-title">Historique agent</h3>
            <div id="modal-body"></div>
        </div>
    `;
    document.body.appendChild(modal);

    function showHistoryModal(agent) {
        const title = modal.querySelector('#modal-title');
        const body = modal.querySelector('#modal-body');
        title.textContent = `Historique — ${agent.name} (${agent.id})`;
        const history = Array.isArray(agent.history) ? agent.history : [];
        if (!history.length) {
            body.innerHTML = '<p>Aucun historique.</p>';
        } else {
            body.innerHTML = '<ol>' + history.map(h => `\n<li><strong>${escapeHtml(h.timestamp||'')}</strong> — <em>${escapeHtml(h.status||'')}</em><div>${escapeHtml(h.task||'')}</div><div>${escapeHtml(h.result||'')}</div></li>`).join('') + '</ol>';
        }
        modal.style.display = 'block';
        // focus on close button for accessibility
        const closeBtn = modal.querySelector('#modal-close');
        if (closeBtn && typeof closeBtn.focus === 'function') {
            closeBtn.focus();
        }
    }

    modal.addEventListener('click', function (e) {
        if (e.target.id === 'agent-history-modal') {
            modal.style.display = 'none';
        }
        if (e.target.id === 'modal-close') {
            modal.style.display = 'none';
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            modal.style.display = 'none';
        }
    });

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    async function requestAgent(action, payload) {
        const response = await fetch('/api/agent-manager?action=' + encodeURIComponent(action), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await response.json();
        return { response, data };
    }

    async function loadAgents() {
        setFeedback('Chargement des agents…', 'info');
        try {
            const response = await fetch('/api/agent-manager?action=list');
            const result = await response.json();
            if (response.ok && result.ok) {
                renderAgents(result.data || []);
                clearFeedback();
            } else {
                setFeedback(result.error || 'Impossible de charger la liste des agents.', 'error');
                listEl.innerHTML = '';
            }
        } catch (error) {
            setFeedback('Erreur réseau lors du chargement des agents.', 'error');
            listEl.innerHTML = '';
        }
    }

    function resetForm() {
        currentAgentId = '';
        idInput.value = '';
        form.reset();
        submitButton.textContent = 'Créer';
        cancelButton.classList.add('hidden');
        clearFeedback();
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const name = nameInput.value.trim();
        const status = statusInput.value;
        const workflow = workflowInput.value.trim();
        const id = idInput.value.trim();

        if (!name) {
            setFeedback('Le nom de l’agent est requis.', 'error');
            return;
        }

        const action = currentAgentId ? 'update' : 'create';
        const payload = { name, status, workflow };
        if (currentAgentId) {
            payload.id = currentAgentId;
        }

        setFeedback(currentAgentId ? 'Mise à jour de l’agent…' : 'Création de l’agent…', 'info');

        try {
            const { response, data } = await requestAgent(action, payload);
            if (response.ok && data.ok) {
                setFeedback(currentAgentId ? 'Agent mis à jour.' : 'Agent créé avec succès.', 'success');
                resetForm();
                loadAgents();
            } else {
                setFeedback(data.error || 'Action sur agent impossible.', 'error');
            }
        } catch (error) {
            setFeedback('Erreur réseau lors de l’opération.', 'error');
        }
    });

    cancelButton.addEventListener('click', function () {
        resetForm();
    });

    const refreshButton = document.getElementById('agent-refresh');
    if (refreshButton) {
        refreshButton.addEventListener('click', function () {
            setFeedback('Rafraîchissement de la liste des agents…', 'info');
            loadAgents();
        });
    }

    listEl.addEventListener('click', async function (event) {
        const target = event.target;
        const agentId = target.getAttribute('data-id');
        if (!agentId) {
            return;
        }

        if (target.classList.contains('run-agent')) {
            setFeedback('Lancement de l’agent…', 'info');
            const btn = target;
            const originalText = btn.textContent;
            try {
                btn.disabled = true;
                btn.textContent = 'Running…';
                const { response, data } = await requestAgent('run', { id: agentId });
                if (response.ok && data.ok) {
                    setFeedback('Agent exécuté avec succès.', 'success');
                    loadAgents();
                } else {
                    setFeedback(data.error || 'Impossible d’exécuter l’agent.', 'error');
                }
            } catch (error) {
                setFeedback('Erreur réseau lors de l’exécution.', 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = originalText;
            }
            return;
        }

        if (target.classList.contains('edit-agent')) {
            const article = target.closest('.agent-card');
            if (!article) return;
            const agentName = article.querySelector('strong')?.textContent || '';
            const status = article.querySelector('.agent-status')?.textContent || 'idle';
            const workflowText = article.querySelector('.agent-card-meta span:last-child')?.textContent || '';
            const workflow = workflowText.replace(/^Workflow:\s*/i, '').trim();

            currentAgentId = agentId;
            idInput.value = agentId;
            nameInput.value = agentName;
            statusInput.value = status;
            workflowInput.value = workflow === '—' ? '' : workflow;
            submitButton.textContent = 'Mettre à jour';
            cancelButton.classList.remove('hidden');
            setFeedback('Édition de l’agent. Modifiez puis cliquez sur Mettre à jour.', 'info');
        }

        if (target.classList.contains('view-history')) {
            // find agent data from currently rendered DOM or reload
            const article = target.closest('.agent-card');
            if (!article) return;
            const id = article.getAttribute('data-id');
            // Try to fetch latest agent data from API
            try {
                const resp = await fetch('/api/agent-manager?action=get', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id })
                });
                const json = await resp.json();
                if (resp.ok && json.ok && json.data) {
                    showHistoryModal(json.data);
                } else {
                    setFeedback('Impossible de charger l\'historique.', 'error');
                }
            } catch (e) {
                setFeedback('Erreur réseau lors du chargement de l\'historique.', 'error');
            }
        }

        if (target.classList.contains('delete-agent')) {
            if (!confirm('Supprimer cet agent ?')) {
                return;
            }
            setFeedback('Suppression de l’agent…', 'info');
            try {
                const { response, data } = await requestAgent('delete', { id: agentId });
                if (response.ok && data.ok) {
                    setFeedback('Agent supprimé.', 'success');
                    resetForm();
                    loadAgents();
                } else {
                    setFeedback(data.error || 'Impossible de supprimer l’agent.', 'error');
                }
            } catch (error) {
                setFeedback('Erreur réseau lors de la suppression.', 'error');
            }
        }
    });

    loadAgents();
});
