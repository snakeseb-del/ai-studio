<?php
declare(strict_types=1);

// Automated tests for the module generator.
// Usage: php run_generator_tests.php

function run($cmd)
{
    $out = [];
    $ret = 0;
    exec($cmd . ' 2>&1', $out, $ret);
    return [implode("\n", $out), $ret];
}

$root = __DIR__;
$generator = $root . '/run_generator.php';
$checkModule = $root . '/check_module.php';

$flags = [
    '--force' => [],
    '--api' => ['Api.php'],
    '--admin' => ['Views/admin.php','Assets/css/style.css','Assets/js/app.js','assets.json'],
    '--frontend' => ['Assets/css/style.css', 'Assets/js/app.js', 'assets.json'],
    '--tests' => ['Tests/run.php','Tests/unit.php','Tests/integration.php'],
    '--example' => ['Views/example_widget.php'],
    '--empty' => [],
    '--full' => ['Api.php','Views/admin.php','Assets/css/style.css','Assets/js/app.js','assets.json','Tests/run.php','Tests/unit.php','Tests/integration.php','Views/example_widget.php']
];

$baseFiles = [
    'module.json','Module.php','Controller.php','Service.php','Repository.php','Routes.php','Config.php','Events.php','Hooks.php','Permissions.php','Helpers.php','README.md',
    'Views/index.php','Views/create.php','Views/edit.php','Views/show.php'
];

$results = [];

foreach (array_keys($flags) as $flag) {
    $name = 'TempGenTest_' . trim($flag, '\\-');
    $moduleDir = __DIR__ . '/../../modules/' . $name;
    // ensure clean
    if (is_dir($moduleDir)) {
        passthru("rmdir /s /q " . escapeshellarg($moduleDir));
    }

    $cmd = "php " . escapeshellarg($generator) . ' ' . escapeshellarg($name) . ' ' . $flag . ' --force';
    echo "Running: $cmd\n";
    [$out, $rc] = run($cmd);
    if ($rc !== 0) {
        $results[$flag] = ['ok' => false, 'error' => "generator failed: $out"];
        continue;
    }

    // optional files list
    $optionalFiles = [
        'Api.php',
        'Views/admin.php',
        'Assets/css/style.css','Assets/js/app.js','assets.json',
        'Tests/run.php','Tests/unit.php','Tests/integration.php',
        'Views/example_widget.php'
    ];

    if ($flag === '--empty') {
        $expected_present = ['module.json','Module.php'];
    } else {
        $expected_present = $baseFiles;
        $expected_present = array_merge($expected_present, $flags[$flag]);
    }

    $expected_absent = [];
    foreach ($optionalFiles as $opt) {
        if (!in_array($opt, $flags[$flag])) $expected_absent[] = $opt;
    }

    $missing = [];
    $present = [];
    foreach ($expected_present as $f) {
        $path = $moduleDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $f);
        if (!file_exists($path)) {
            $missing[] = $f;
        } else {
            $present[] = $f;
        }
    }

    $unexpected_present = [];
    foreach ($expected_absent as $f) {
        $path = $moduleDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $f);
        if (file_exists($path)) $unexpected_present[] = $f;
    }

    // verify php -l for all php files in module
    $phpFiles = [];
    if (is_dir($moduleDir)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($moduleDir));
        foreach ($it as $file) {
            if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
                $phpFiles[] = $file->getPathname();
            }
        }
    }
    $lintErrors = [];
    foreach ($phpFiles as $pf) {
        [$o, $r] = run('php -l ' . escapeshellarg($pf));
        if ($r !== 0) {
            $lintErrors[$pf] = $o;
        }
    }

    // run check_module to verify registration (best-effort)
    [$checkOut, $checkRc] = run('php ' . escapeshellarg($checkModule) . ' ' . escapeshellarg($name));
    $checkData = null;
    if ($checkRc === 0) {
        $json = @json_decode($checkOut, true);
        if (is_array($json)) $checkData = $json;
    }

    // cleanup: remove module directory and unregister from modules.json and storage/modules.json
    $delCmd = 'php -r "function rr(\$d){foreach(new RecursiveIteratorIterator(new RecursiveDirectoryIterator(\$d, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as \$f){(\$f->isDir()?@rmdir(\$f->getPathname()):@unlink(\$f->getPathname()));} @rmdir(\$d);} rr(' . var_export($moduleDir, true) . ');"';
    run($delCmd);

    // remove from modules.json files
    $mods = [__DIR__ . '/../../modules/modules.json', __DIR__ . '/../../storage/modules.json'];
    foreach ($mods as $mfile) {
        if (!file_exists($mfile)) continue;
        $content = @file_get_contents($mfile);
        $arr = @json_decode($content, true);
        if (is_array($arr)) {
            $changed = false;
            foreach ($arr as $k => $v) {
                if (is_string($v) && stripos($v, $name) !== false) { unset($arr[$k]); $changed = true; }
                if (is_array($v) && isset($v['name']) && $v['name'] === $name) { unset($arr[$k]); $changed = true; }
            }
            if ($changed) {
                file_put_contents($mfile, json_encode(array_values($arr), JSON_PRETTY_PRINT));
            }
        }
    }

    $results[$flag] = [
        'ok' => empty($missing) && empty($lintErrors) && empty($unexpected_present),
        'missing_files' => $missing,
        'unexpected_present_files' => $unexpected_present,
        'present_files' => $present,
        'lint_errors' => $lintErrors,
        'check_module' => $checkData,
    ];
    echo json_encode($results[$flag], JSON_PRETTY_PRINT) . "\n";
}

echo "\n=== SUMMARY ===\n";
echo json_encode($results, JSON_PRETTY_PRINT) . "\n";
