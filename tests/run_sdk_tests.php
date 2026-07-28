<?php
require_once __DIR__ . '/../bootstrap.php';

$results = [];
try {
    $c = ai_studio_container();
    $results['container'] = 'ok';
} catch (\Throwable $e) {
    echo "Container init failed: " . $e->getMessage() . "\n";
    exit(1);
}

// EventDispatcher
try {
    $ed = $c->get('event_dispatcher');
    $ok = is_object($ed) && method_exists($ed, 'addListener') && method_exists($ed, 'dispatch');
    $results['EventDispatcher'] = $ok ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['EventDispatcher'] = 'error:'.$e->getMessage(); }

// HookManager
try {
    $hm = $c->get('hook_manager');
    $called = false;
    $hm->add('sdk_test_hook', function() use (&$called) { $called = true; });
    $hm->run('sdk_test_hook');
    $results['HookManager'] = $called ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['HookManager'] = 'error:'.$e->getMessage(); }

// ServiceContainer
try {
    $c->set('sdk_test_value', 123);
    $results['ServiceContainer'] = ($c->get('sdk_test_value') === 123) ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['ServiceContainer'] = 'error:'.$e->getMessage(); }

// RouterManager
try {
    $rm = $c->get('router_manager');
    $rm->add('/__sdk_test', 'handler');
    $results['RouterManager'] = ($rm->match('/__sdk_test') === 'handler') ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['RouterManager'] = 'error:'.$e->getMessage(); }

// AssetManager
try {
    $am = $c->get('asset_manager');
    $am->register('sdk_mod', ['css'=>['/a.css'], 'js'=>['/b.js']]);
    $css = $am->renderCss('sdk_mod');
    $js = $am->renderJs('sdk_mod');
    $results['AssetManager'] = (strpos($css, '<link') !== false && strpos($js, '<script') !== false) ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['AssetManager'] = 'error:'.$e->getMessage(); }

// Configuration
try {
    $cfg = $c->get('configuration');
    $merged = $cfg->merge(['g'=>1], ['m'=>2], ['p'=>3]);
    $results['Configuration'] = (isset($merged['g']) && isset($merged['m']) && isset($merged['p'])) ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['Configuration'] = 'error:'.$e->getMessage(); }

// Logger
try {
    $logger = $c->get('logger');
    $logger->info('sdk-run');
    $logfile = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'ai_studio.log';
    $results['Logger'] = is_file($logfile) ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['Logger'] = 'error:'.$e->getMessage(); }

// CacheManager
try {
    $cache = $c->get('cache');
    $cache->set('sdk_key', 'sdk_val', 5);
    $results['CacheManager'] = ($cache->get('sdk_key') === 'sdk_val') ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['CacheManager'] = 'error:'.$e->getMessage(); }

// PluginManager
try {
    $pm = $c->get('plugin_manager');
    $plugins = $pm->getPlugins();
    $results['PluginManager'] = is_array($plugins) ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['PluginManager'] = 'error:'.$e->getMessage(); }

// ModuleManager
try {
    $mm = ai_studio();
    $mm->discoverModules(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'modules');
    foreach ($mm->getDiscovered() as $moduleName => $meta) {
        $mm->enableModule($moduleName);
    }
    $discovered = $mm->getDiscovered();
    $results['ModuleManager'] = is_array($discovered) ? 'ok' : 'fail';
} catch (\Throwable $e) { $results['ModuleManager'] = 'error:'.$e->getMessage(); }

// Output results
echo "SDK Integration Test Results:\n";
foreach ($results as $k => $v) {
    echo sprintf(" - %s: %s\n", $k, $v);
}

// Exit code non-zero if any fail
$fails = 0;
foreach ($results as $v) if ($v !== 'ok') $fails++;
exit($fails > 0 ? 2 : 0);
