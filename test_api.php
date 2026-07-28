<?php
// Test the AI Chat API
require 'bootstrap.php';

// Mock the POST request
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['REQUEST_URI'] = '/api/ai-chat';
$_SERVER['CONTENT_TYPE'] = 'application/json';

// Simulate the request body
$json = json_encode(['action' => 'create', 'title' => 'Test Conversation']);

// Mock php://input
$old_ini = ini_get('auto_prepend_file');
ini_set('auto_prepend_file', '');

// Create a temp stream
$stream = tmpfile();
fwrite($stream, $json);
rewind($stream);

// Now test by calling the API directly
$container = ai_studio_container();
$router = $container->get('router_manager');
$handler = $router->match('/api/ai-chat');

echo "Handler: ";
var_dump($handler);
echo "\n";

if ($handler) {
    // Try to execute it
    if (is_string($handler) && strpos($handler, '::') !== false) {
        [$class, $method] = explode('::', $handler);
        if (class_exists($class)) {
            $object = new $class();
            
            // Mock the POST data
            $_POST = json_decode($json, true);
            $result = $object->$method();
            
            echo "Result:\n";
            var_dump($result);
        } else {
            echo "Class not found: $class\n";
        }
    }
}
