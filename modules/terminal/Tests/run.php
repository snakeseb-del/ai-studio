<?php
require_once dirname(__DIR__, 3) . '/bootstrap.php';

function assertCondition(bool $condition, string $message, array &$errors): void
{
    if (!$condition) {
        $errors[] = $message;
    }
}

$errors = [];
$moduleMeta = json_decode(file_get_contents(__DIR__ . '/../module.json'), true);
assertCondition(is_array($moduleMeta), 'module.json is invalid JSON', $errors);
assertCondition(($moduleMeta['name'] ?? '') === 'terminal', 'module.json missing name terminal', $errors);
assertCondition(isset($moduleMeta['version']), 'module.json missing version', $errors);

$container = ai_studio_container();
assertCondition($container !== null, 'Container initialization failed', $errors);
assertCondition($container->has('router_manager'), 'Router manager missing', $errors);
assertCondition($container->has('asset_manager'), 'Asset manager missing', $errors);
assertCondition($container->has('terminal.service'), 'Terminal service missing', $errors);

$service = $container->get('terminal.service');
assertCondition(is_object($service), 'Terminal service is not an object', $errors);
assertCondition(method_exists($service, 'listSessions'), 'Terminal service missing listSessions', $errors);
assertCondition(method_exists($service, 'createSession'), 'Terminal service missing createSession', $errors);

$session = $service->createSession('Test Terminal');
assertCondition(is_array($session) && !empty($session['id']), 'createSession failed', $errors);
assertCondition($service->getSession($session['id']) !== null, 'getSession failed', $errors);
assertCondition(is_array($service->listSessions()), 'listSessions failed', $errors);

$result = $service->runCommand($session['id'], 'echo TerminalTest', 5);
assertCondition(is_array($result), 'runCommand returned invalid response', $errors);
assertCondition(isset($result['ok']), 'runCommand missing ok param', $errors);

$processId = $result['process_id'] ?? '';
assertCondition($processId !== '', 'runCommand did not return process_id', $errors);

$output = $service->getOutput($processId);
assertCondition(is_array($output), 'getOutput returned invalid response', $errors);
assertCondition(isset($output['stdout'], $output['stderr'], $output['meta']), 'getOutput missing fields', $errors);

if (empty($errors)) {
    echo "Terminal module test passed.\n";
    exit(0);
}

echo "Terminal module test failed:\n";
foreach ($errors as $error) {
    echo " - $error\n";
}
exit(2);
