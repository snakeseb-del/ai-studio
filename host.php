<?php
// Minimal AI Development Studio host environment for functional recipe testing.
// Use with PHP built-in server from the ai-development-studio directory:
// php -S 127.0.0.1:9010 host.php

if (php_sapi_name() === 'cli-server') {
    $uriPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $uriPath;
    if ($uriPath !== '/' && is_file($file)) {
        return false;
    }
}

require_once __DIR__ . '/bootstrap.php';

$container = ai_studio_container();
$router = $container->get('router_manager');
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$route = $path !== false && $path !== null && $path !== '' ? $path : '/';

if ($route === '/api' || $route === '/api/' || $route === '/api/index.php' || strpos($route, '/api/diagnostics') === 0) {
    require_once __DIR__ . '/api/index.php';
    exit;
}

if ($route === '/' || $route === '/host' || $route === '/host.php') {
    http_response_code(200);
    header('Content-Type: text/html; charset=utf-8');
    $routes = $router->getRoutes();
    $modules = array_keys($container->get('module_manager')->getModules());
    $assets = [];
    foreach ($routes as $path => $handler) {
        $assets[] = htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>AI Development Studio Host</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 24px; }
            h1, h2 { margin-bottom: 0.2em; }
            pre { background: #f6f6f6; padding: 12px; border: 1px solid #ddd; overflow-x: auto; }
            ul { margin-top: 0; }
            .box { margin-bottom: 24px; }
        </style>
    </head>
    <body>
        <h1>AI Development Studio Host</h1>
        <div class="box">
            <p>Use this minimal host to validate module routes, API, assets and HTTP errors.</p>
            <ul>
                <li><a href="/host">Host status</a></li>
                <li><a href="/ai-studio/dashboard">Dashboard module</a></li>
                <li><a href="/api/index.php">API entrypoint</a></li>
            </ul>
        </div>
        <div class="box">
            <h2>Discovered modules</h2>
            <ul>
                <?php foreach ($modules as $module): ?>
                    <li><?php echo htmlspecialchars($module, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="box">
            <h2>Registered routes</h2>
            <pre><?php echo htmlspecialchars(json_encode($routes, JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8'); ?></pre>
        </div>
        <div class="box">
            <h2>Assets</h2>
            <pre><?php echo htmlspecialchars(json_encode($container->get('module_manager')->getModules(), JSON_PRETTY_PRINT), ENT_QUOTES, 'UTF-8'); ?></pre>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$handler = $router->match($route);
if ($handler === null) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo "404 Not Found\nRoute not registered: $route";
    exit;
}

try {
    if (is_array($handler) && count($handler) === 2 && class_exists($handler[0])) {
        [$class, $method] = $handler;
        $object = new $class();
        $result = $object->$method();
    } elseif (is_string($handler) && strpos($handler, '::') !== false) {
        [$class, $method] = explode('::', $handler);
        if (class_exists($class)) {
            $object = new $class();
            $result = $object->$method();
        } else {
            throw new RuntimeException("Class not found: $class");
        }
    } elseif (is_callable($handler)) {
        $result = call_user_func($handler);
    } else {
        throw new RuntimeException('Unsupported handler type.');
    }

    if (is_string($result)) {
        echo $result;
    } elseif (is_array($result) || is_object($result)) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    } else {
        echo (string) $result;
    }
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "500 Internal Server Error\n";
    echo $e->getMessage();
}
