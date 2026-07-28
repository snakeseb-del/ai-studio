<?php
$root = realpath(__DIR__ . '/../../');
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$errors = [];
foreach ($it as $f) {
    if (!$f->isFile()) continue;
    if (strtolower($f->getExtension()) !== 'php') continue;
    $file = $f->getPathname();
    $out = [];
    $rc = 0;
    exec('php -l '.escapeshellarg($file).' 2>&1', $out, $rc);
    if ($rc !== 0) $errors[$file] = implode("\n", $out);
}
echo json_encode($errors, JSON_PRETTY_PRINT);
