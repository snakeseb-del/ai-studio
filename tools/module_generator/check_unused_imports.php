<?php
$mods = ['Blog','Shop','Forum','CRM','Calendar'];
$results = [];
foreach ($mods as $m) {
    $files = ['Module.php','Controller.php','Service.php','Repository.php','Api.php','Helpers.php'];
    $unused = [];
    foreach ($files as $f) {
        $path = __DIR__ . '/../../modules/' . $m . '/' . $f;
        if (!is_file($path)) continue;
        $content = file_get_contents($path);
        if (preg_match_all('/use\s+([^;]+);/i', $content, $matches)) {
            foreach ($matches[1] as $full) {
                $parts = explode('\\', trim($full));
                $short = end($parts);
                // search short name usage
                if (strpos($content, $short) === false) {
                    $unused[$m][] = ['file'=>$f,'import'=>trim($full)];
                }
            }
        }
    }
}
echo json_encode($unused, JSON_PRETTY_PRINT);
