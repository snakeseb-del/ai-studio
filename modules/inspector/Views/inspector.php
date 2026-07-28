<?php
/** @var array $data */
$version = $data['version'] ?? '0.1.0';
$features = $data['features'] ?? [];
$prefs = $data['preferences'] ?? [];
$style = @file_get_contents(__DIR__ . '/../Assets/css/inspector.css');
$script = @file_get_contents(__DIR__ . '/../Assets/js/inspector.js');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>AI Studio Inspector</title>
  <?php if ($style !== false): ?>
    <style><?php echo $style; ?></style>
  <?php endif; ?>
</head>
<body>
  <div id="inspector-root" class="inspector-shell" data-version="<?php echo htmlspecialchars($version); ?>">
    <button id="inspector-toggle" class="inspector-toggle">Inspector</button>
    <div id="inspector-panel" class="inspector-panel" aria-hidden="true">
      <header class="inspector-header">AI Studio Inspector <span class="inspector-version"><?php echo htmlspecialchars($version); ?></span></header>
      <div class="inspector-tabs">
        <button data-tab="info" class="is-active">Informations</button>
        <button data-tab="html">HTML</button>
        <button data-tab="css">CSS</button>
        <button data-tab="computed">Styles calculés</button>
        <button data-tab="attrs">Attributs</button>
        <button data-tab="events">Évènements</button>
        <button data-tab="parents">Parents</button>
        <button data-tab="children">Enfants</button>
        <button data-tab="access">Accessibilité</button>
        <button data-tab="responsive">Responsive</button>
        <button data-tab="ai">IA</button>
      </div>
      <div class="inspector-content">
        <div data-panel="info" class="panel is-active">Sélectionnez un élément pour voir ses informations.</div>
        <div data-panel="html" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="css" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="computed" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="attrs" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="events" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="parents" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="children" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="access" class="panel">Aucun élément sélectionné.</div>
        <div data-panel="responsive" class="panel">Responsive tools coming.</div>
        <div data-panel="ai" class="panel">IA output placeholder.</div>
      </div>
    </div>
  </div>

  <?php if ($script !== false): ?>
    <script><?php echo $script; ?></script>
  <?php endif; ?>
</body>
</html>
