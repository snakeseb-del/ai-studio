<?php
require __DIR__ . '/../bootstrap.php';

$providerApiKey = getenv('GEMINI_API_KEY') ?: 'YOUR_GEMINI_API_KEY';

$api = new \AIStudio\Modules\AiChat\Api();
$res = $api->handleAction('create', [
    'provider' => 'gemini',
    'model' => 'gemini-2.0-flash',
    'provider_api_key' => $providerApiKey
]);
print_r($res);
if ($res['ok']) {
    $id = $res['data']['id'];
    $r2 = $api->handleAction('add-message', [
        'conversation_id' => $id,
        'content' => 'Triggering HTTP 500 for debug',
        'provider' => 'gemini',
        'model' => 'gemini-2.0-flash',
        'provider_api_key' => $providerApiKey
    ]);
    print_r($r2);
} else {
    echo "create failed\n";
}
