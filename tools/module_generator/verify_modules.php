<?php
require_once __DIR__ . '/../../bootstrap.php';
$mods = ['Blog','Shop','Forum','CRM','Calendar'];
$report = [];
foreach ($mods as $m) {
    $modDir = __DIR__ . '/../../modules/' . $m;
    $filesCount = 0;
    if (is_dir($modDir)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($modDir));
        foreach ($it as $f) { if ($f->isFile()) $filesCount++; }
    }
    $lintErrors = [];
    if (is_dir($modDir)) {
        $it2 = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($modDir));
        foreach ($it2 as $f) {
            if ($f->isFile() && strtolower($f->getExtension()) === 'php') {
                $cmd = 'php -l ' . escapeshellarg($f->getPathname()) . ' 2>&1';
                exec($cmd, $out, $rc);
                if ($rc !== 0) $lintErrors[] = implode("\n", $out);
            }
        }
    }
    $c = ai_studio_container();
    $class = '\\AIStudio\\Modules\\' . $m . '\\Module';
    $registered = false;
    if (class_exists($class)) {
        try { $class::register($c); $registered = true; } catch (Throwable $e) { $registered = false; }
    }
    $assets = [];
    try { $assets = $c->get('asset_manager')->getAssets($m); } catch (Throwable $e) { }
    $routes = [];
    try { $routes = $c->get('router_manager')->getRoutes(); } catch (Throwable $e) { }
    $testFile = __DIR__ . '/../../modules/' . $m . '/Tests/run.php';
    $testRc = null;
    if (is_file($testFile)) {
        passthru('php ' . escapeshellarg($testFile), $testRc);
    }
    $report[$m] = [
        'files_count' => $filesCount,
        'lint_errors' => count($lintErrors),
        'registered' => $registered,
        'assets' => $assets,
        'routes_count' => count($routes),
        'tests_exit_code' => $testRc,
    ];
}
echo json_encode($report, JSON_PRETTY_PRINT);
