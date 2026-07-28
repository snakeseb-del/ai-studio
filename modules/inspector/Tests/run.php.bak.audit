<?php
require_once dirname(__DIR__, 3) . '/bootstrap.php';

function assertCondition(bool $c, string $m, array &$errors){ if(!$c) $errors[] = $m; }

$errors = [];

// module.json
$meta = json_decode(file_get_contents(__DIR__ . '/../module.json'), true);
assertCondition(is_array($meta), 'module.json invalid', $errors);
assertCondition(($meta['name'] ?? '') === 'inspector', 'module.json name wrong', $errors);

// classes
try{
  $container = ai_studio_container();
  assertCondition($container !== null, 'container init failed', $errors);
  $repo = new AIStudio\Modules\Inspector\Repository($container);
  $svc = new AIStudio\Modules\Inspector\Service($container);
  $ctrl = new AIStudio\Modules\Inspector\Controller();
  assertCondition(is_array($repo->loadPreferences()), 'Repository loadPreferences failed', $errors);
  $data = $svc->getInitialData();
  assertCondition(is_array($data) && isset($data['version']), 'Service getInitialData failed', $errors);
  $out = $ctrl->index();
  assertCondition(strpos($out, 'AI Studio Inspector') !== false, 'View missing title', $errors);
  assertCondition(strpos($out, 'inspector-root') !== false, 'View missing root element', $errors);
  // assets presence
  $css = file_get_contents(__DIR__ . '/../Assets/css/inspector.css');
  $js = file_get_contents(__DIR__ . '/../Assets/js/inspector.js');
  assertCondition(strpos($css, '.inspector-shell') !== false, 'CSS missing inspector-shell', $errors);
  assertCondition(strpos($js, 'AIStudioInspector') !== false, 'JS missing API object', $errors);
} catch (\Throwable $e){ $errors[] = 'Exception: '. $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine(); }

if(!empty($errors)){
  echo "Inspector tests failed:\n";
  foreach($errors as $err) echo " - $err\n";
  exit(1);
}
echo "Inspector module tests passed.".PHP_EOL;
