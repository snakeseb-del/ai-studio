<?php
require __DIR__ . '/../bootstrap.php';

$providerApiKey = getenv('GEMINI_API_KEY') ?: 'YOUR_GEMINI_API_KEY';

$api = new \AIStudio\Modules\AiChat\Api();
$res = $api->handleAction('create', [
    'provider' => 'gemini',
    'model' => 'models/gemini-3.6-flash',
    'provider_api_key' => $providerApiKey
]);
print_r($res);
if ($res['ok']) {
    $id = $res['data']['id'];
    $r2 = $api->handleAction('add-message', [
        'conversation_id' => $id,
        'content' => 'Hello from E2E test',
        'provider' => 'gemini',
        'model' => 'models/gemini-3.6-flash',
        'provider_api_key' => $providerApiKey
    ]);
    print_r($r2);
} else {
    echo "create failed\n";
}
