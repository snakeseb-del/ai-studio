document.addEventListener('DOMContentLoaded', function () {
  const table = document.querySelector('.file-explorer-list tbody');
  const previewContent = document.getElementById('preview-content');
  const previewFilename = document.getElementById('preview-filename');
  const refreshBtn = document.getElementById('refresh-btn');
  const uploadBtn = document.getElementById('upload-btn');
  const newFolderBtn = document.getElementById('new-folder-btn');

  function apiRequest(action, params = {}) {
    return fetch('/ai-studio/file-explorer/api', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(Object.assign({ action }, params)),
    }).then(res => res.json());
  }

  function refresh(path = '') {
    apiRequest('list', { path }).then(data => {
      if (!data.ok) return;
      renderItems(data.items);
      updateBreadcrumbs(data.breadcrumbs);
    });
  }

  function renderItems(items) {
    if (!table) return;
    table.innerHTML = '';
    items.forEach(item => {
      const row = document.createElement('tr');
      row.dataset.path = item.path;
      row.className = item.is_dir ? 'directory' : 'file';
      row.innerHTML = `
        <td>${item.name}</td>
        <td>${item.is_dir ? 'Dossier' : 'Fichier'}</td>
        <td>${item.is_dir ? '-' : item.size + ' B'}</td>
        <td>${new Date(item.modified * 1000).toISOString().replace('T', ' ').replace('Z', '')}</td>
        <td>
          ${item.is_dir ? '<button class="open-folder">Ouvrir</button>' : '<button class="preview-file">Aperçu</button>'}
          <button class="rename-item">Renommer</button>
          <button class="delete-item">Supprimer</button>
        </td>`;
      table.appendChild(row);
    });
  }

  function updateBreadcrumbs(crumbs) {
    const breadcrumb = document.querySelector('.breadcrumb');
    if (!breadcrumb) return;
    breadcrumb.innerHTML = '';
    crumbs.forEach((crumb, index) => {
      const link = document.createElement('a');
      link.href = '#';
      link.textContent = crumb.label;
      link.dataset.path = crumb.path;
      link.addEventListener('click', function (event) {
        event.preventDefault();
        refresh(this.dataset.path);
      });
      breadcrumb.appendChild(link);
      if (index < crumbs.length - 1) {
        const sep = document.createElement('span');
        sep.textContent = '›';
        breadcrumb.appendChild(sep);
      }
    });
  }

  function attachActions() {
    if (!table) return;
    table.querySelectorAll('.open-folder').forEach(button => {
      button.addEventListener('click', function () {
        const row = this.closest('tr');
        if (!row) return;
        refresh(row.dataset.path);
      });
    });
    table.querySelectorAll('.preview-file').forEach(button => {
      button.addEventListener('click', function () {
        const row = this.closest('tr');
        if (!row) return;
        apiRequest('preview', { path: row.dataset.path }).then(data => {
          if (!data.ok) return;
          previewFilename.textContent = data.preview.name;
          previewContent.textContent = data.preview.content || 'Aucun contenu disponible.';
        });
      });
    });
    table.querySelectorAll('.rename-item').forEach(button => {
      button.addEventListener('click', function () {
        const row = this.closest('tr');
        if (!row) return;
        const newName = prompt('Nom du fichier/dossier', row.dataset.path.split('/').pop());
        if (!newName) return;
        apiRequest('rename', { path: row.dataset.path, name: newName }).then(refreshResponse);
      });
    });
    table.querySelectorAll('.delete-item').forEach(button => {
      button.addEventListener('click', function () {
        const row = this.closest('tr');
        if (!row) return;
        if (!confirm('Supprimer cet élément ?')) return;
        apiRequest('delete', { path: row.dataset.path }).then(refreshResponse);
      });
    });
  }

  function refreshResponse(data) {
    if (!data.ok) {
      alert(data.error || 'Erreur API');
      return;
    }
    refresh();
  }

  refresh();
  setInterval(attachActions, 200);

  refreshBtn?.addEventListener('click', function () {
    refresh();
  });
  uploadBtn?.addEventListener('click', function () {
    const path = '';
    const filename = prompt('Nom du fichier');
    if (!filename) return;
    const content = prompt('Contenu du fichier');
    apiRequest('upload', { path, name: filename, content: content ?? '' }).then(refreshResponse);
  });
  newFolderBtn?.addEventListener('click', function () {
    const name = prompt('Nom du nouveau dossier');
    if (!name) return;
    apiRequest('mkdir', { path: '', name }).then(refreshResponse);
  });
});