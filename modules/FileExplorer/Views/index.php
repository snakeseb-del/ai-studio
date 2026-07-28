<?php
/** @var array $data */
$root = $data['root'] ?? '';
$items = $data['items'] ?? [];
$breadcrumbs = $data['breadcrumbs'] ?? [];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>AI Studio File Explorer</title>
  <link rel="stylesheet" href="/ai-studio/modules/FileExplorer/Assets/css/file-explorer.css">
</head>
<body>
  <div class="file-explorer-shell" data-api-url="/ai-studio/file-explorer/api">
    <header class="file-explorer-header">
      <h1>File Explorer</h1>
      <div class="breadcrumb">
        <?php foreach ($breadcrumbs as $crumb): ?>
          <a href="#" data-path="<?php echo htmlspecialchars($crumb['path']); ?>"><?php echo htmlspecialchars($crumb['label']); ?></a>
          <?php if ($crumb !== end($breadcrumbs)): ?>
            <span>›</span>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </header>

    <section class="file-explorer-main">
      <div class="file-explorer-panel">
        <div class="file-explorer-toolbar">
          <button id="refresh-btn">Rafraîchir</button>
          <button id="upload-btn">Téléverser</button>
          <button id="new-folder-btn">Nouveau dossier</button>
        </div>
        <div class="file-explorer-list">
          <table>
            <thead>
              <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Taille</th>
                <th>Modifié</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr data-path="<?php echo htmlspecialchars($item['path']); ?>" class="<?php echo $item['is_dir'] ? 'directory' : 'file'; ?>">
                  <td><?php echo htmlspecialchars($item['name']); ?></td>
                  <td><?php echo $item['is_dir'] ? 'Dossier' : 'Fichier'; ?></td>
                  <td><?php echo $item['is_dir'] ? '-' : number_format($item['size']); ?> B</td>
                  <td><?php echo date('Y-m-d H:i:s', $item['modified']); ?></td>
                  <td>
                    <?php if ($item['is_dir']): ?>
                      <button class="open-folder">Ouvrir</button>
                    <?php else: ?>
                      <button class="preview-file">Aperçu</button>
                    <?php endif; ?>
                    <button class="rename-item">Renommer</button>
                    <button class="delete-item">Supprimer</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <aside class="file-explorer-preview">
        <div class="preview-header">
          <h2>Aperçu</h2>
          <div id="preview-filename">Aucun fichier sélectionné</div>
        </div>
        <div id="preview-content" class="preview-content">Sélectionnez un fichier pour voir son contenu ici.</div>
      </aside>
    </section>
  </div>
  <script src="/ai-studio/modules/FileExplorer/Assets/js/file-explorer.js"></script>
</body>
</html>
