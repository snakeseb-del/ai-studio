<?php
$mods = ['Blog','Shop','Forum','CRM','Calendar'];
$results = [];
foreach ($mods as $m) {
    $files = ['Module.php','Controller.php','Service.php','Repository.php','Api.php','Helpers.php'];
    $bad = [];
    foreach ($files as $f) {
        $path = __DIR__ . '/../../modules/' . $m . '/' . $f;
        if (!is_file($path)) continue;
        $content = file_get_contents($path);
        if (preg_match('/^namespace\s+([^;]+);/m', $content, $match)) {
            $ns = trim($match[1]);
            if (strpos($ns, 'AIStudio\\Modules\\' . $m) !== 0) {
                $bad[] = $f;
            }
        } else {
            $bad[] = $f;
        }
    }
    $results[$m] = ['bad_files' => $bad];
}
echo json_encode($results, JSON_PRETTY_PRINT);
