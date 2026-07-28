<?php
declare(strict_types=1);

// Repo audit and best-effort auto-fix script.
// Usage: php audit_and_fix.php

function scanFiles(string $root, array $ext = ['php','js','html']) : array {
    $files = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
    foreach ($it as $f) {
        if (!$f->isFile()) continue;
        $extn = strtolower(pathinfo($f->getFilename(), PATHINFO_EXTENSION));
        if (in_array($extn, $ext)) $files[] = $f->getPathname();
    }
    return $files;
}

function run($cmd) { $out=[]; $rc=0; exec($cmd.' 2>&1',$out,$rc); return [implode("\n",$out),$rc]; }

$root = realpath(__DIR__ . '/../../');
echo "Repo root: $root\n";

$patterns = [
    'TODO' => '/\\bTODO\\b/i',
    'FIXME' => '/\\bFIXME\\b/i',
    'DEBUG' => '/\\bDEBUG\\b/i',
    'console.log' => '/console\\.log\\(/i',
    'var_dump' => '/var_dump\\(/i',
    'print_r' => '/print_r\\(/i',
    'die' => '/\\bdie\\s*\\(/i',
    'exit' => '/\\bexit\\s*\\(/i'
];

$files = scanFiles($root);
$report = [];

foreach ($files as $file) {
    $txt = @file_get_contents($file);
    if ($txt === false) continue;
    foreach ($patterns as $k => $re) {
        if (preg_match_all($re, $txt, $m, PREG_OFFSET_CAPTURE)) {
            foreach ($m as $matches) {
                foreach ($matches as $match) {
                    $report[] = ['file'=>$file,'type'=>$k,'snippet'=>substr($txt,$match[1],50)];
                }
            }
        }
    }
}

// namespaces validation: ensure namespace starts with AIStudio\
$nsIssues = [];
foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') continue;
    $txt = @file_get_contents($file);
    if (preg_match('/^\s*namespace\s+(.+?);/m', $txt, $m)) {
        $ns = trim($m[1]);
        if (strpos($ns, 'AIStudio') !== 0) {
            $nsIssues[] = ['file'=>$file,'namespace'=>$ns];
        }
    }
}

// php -l check
$lintErrors = [];
foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') continue;
    [$o,$r] = run('php -l '.escapeshellarg($file));
    if ($r !== 0) $lintErrors[$file] = $o;
}

// duplicate detection (naive): hash file contents
$hashes = [];
foreach ($files as $file) {
    $h = sha1_file($file);
    $hashes[$h][] = $file;
}
$dups = array_filter($hashes, function($v){return count($v)>1;});

// attempt auto-fix: replace offending tokens with a commented marker (best-effort)
$fixed = [];
foreach ($report as $item) {
    $file = $item['file'];
    // avoid modifying this audit script itself
    if (realpath($file) === realpath(__FILE__)) continue;
    // skip backup files
    if (substr($file, -9) === '.bak.audit') continue;
    $txt = @file_get_contents($file);
    if ($txt === false) continue;
    $orig = $txt;
    foreach ($patterns as $k => $re) {
        $txt = preg_replace($re, '/*AUDIT_REMOVED*/', $txt);
    }
    if ($txt !== $orig) {
        copy($file, $file . '.bak.audit');
        file_put_contents($file, $txt);
        $fixed[] = $file;
    }
}

$reportSummary = [
    'matches' => $report,
    'namespace_issues' => $nsIssues,
    'lint_errors' => $lintErrors,
    'duplicates' => $dups,
    'auto_fixed_files' => $fixed,
];

file_put_contents(__DIR__.'/audit_report.json', json_encode($reportSummary, JSON_PRETTY_PRINT));

echo "Audit complete. Report: " . __DIR__ . '/audit_report.json' . "\n";

// run generator tests after fixes
echo "Running generator tests...\n";
[$out,$rc] = run('php ' . escapeshellarg(__DIR__ . '/../module_generator/run_generator_tests.php'));
echo $out . "\n";

// re-run lint check
echo "Re-running php -l across repo...\n";
$lintErrors2 = [];
foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) !== 'php') continue;
    [$o,$r] = run('php -l '.escapeshellarg($file));
    if ($r !== 0) $lintErrors2[$file] = $o;
}
file_put_contents(__DIR__.'/audit_report_after.json', json_encode(['lint_before'=>$lintErrors,'lint_after'=>$lintErrors2,'fixed'=>$fixed], JSON_PRETTY_PRINT));

echo "Audit+fix finished. Reports: audit_report.json, audit_report_after.json\n";
