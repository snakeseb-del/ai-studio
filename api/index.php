<?php
// Lightweight API entrypoint for AI Development Studio modules.
// Modules can register endpoints under `api/` and expose them here.
require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$path = $_SERVER['REQUEST_URI'] ?? '/';
$base = dirname($_SERVER['SCRIPT_NAME']);
$route = substr($path, strlen($base));

// Simple internal routing for API: expose diagnostics at /api/diagnostics
if (preg_match('#^/(?:ai-studio/)?diagnostics#', $route)) {
	require_once __DIR__ . '/../bootstrap.php';
	try {
		$container = null;
		if (function_exists('ai_studio_container')) {
			$container = ai_studio_container();
		} elseif (function_exists('ai_studio')) {
			$mm = ai_studio();
			$container = new \AIStudio\Services\ServiceContainer();
			$container->set('module_manager', $mm);
			$container->set('router_manager', new \AIStudio\Services\RouterManager());
			$container->set('plugin_manager', new \AIStudio\Services\PluginManager(AI_STUDIO_PATH . '/plugins', $container));
		}
		if ($container !== null) {
			$diag = new \AIStudio\Controllers\DiagnosticsController($container);
			echo json_encode(['ok' => true, 'html' => $diag->index()]);
			exit;
		}
	} catch (\Throwable $e) {
		echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
		exit;
	}
}

// Try to route through the module router
if (strpos($route, '/api/') === 0) {
	try {
		$container = ai_studio_container();
		$router = $container->get('router_manager');
		$handler = $router->match($route);
		
		if ($handler !== null) {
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
				echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
			} else {
				echo (string) $result;
			}
			exit;
		}
	} catch (\Throwable $e) {
		http_response_code(500);
		echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
		exit;
	}
}

echo json_encode(['ok' => true, 'route' => $route]);
