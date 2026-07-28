<?php
require __DIR__ . '/bootstrap.php';
$class = '\\AIStudio\\Modules\\AiChat\\Module';
$class = ltrim($class, '\\');
$prefix = 'AIStudio\\';
$relative = substr($class, strlen($prefix));
$parts = explode('\\', $relative);
$mapping = [
    'services' => 'services',
    'controllers' => 'controllers',
    'models' => 'models',
    'modules' => 'modules',
];
$base = AI_STUDIO_PATH;
if (!empty($parts) && isset($mapping[strtolower($parts[0])])) {
    $base = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . $mapping[strtolower($parts[0])];
    array_shift($parts);
}
$normalize = function (string $segment): string {
    return strtolower(preg_replace('/[^a-z0-9]+/', '', $segment));
};
function resolveSegments(string $base, array $segments, callable $normalize): ?string {
    $current = rtrim($base, "\\/");
    $count = count($segments);
    foreach ($segments as $idx => $segment) {
        if ($idx === $count - 1) {
            $entries = @scandir($current);
            if (!is_array($entries)) {
                return null;
            }
            $normalizedSegment = $normalize($segment);
            $found = null;
            foreach ($entries as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                if (!is_file($current . DIRECTORY_SEPARATOR . $entry)) {
                    continue;
                }
                $name = pathinfo($entry, PATHINFO_FILENAME);
                if (strcasecmp($name, $segment) === 0 || $normalize($name) === $normalizedSegment) {
                    $found = $entry;
                    break;
                }
            }
            if ($found === null) {
                return null;
            }
            return $current . DIRECTORY_SEPARATOR . $found;
        }
        if (!is_dir($current)) {
            return null;
        }
        $entries = @scandir($current);
        if (!is_array($entries)) {
            return null;
        }
        $normalizedSegment = $normalize($segment);
        $found = null;
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            if (strcasecmp($entry, $segment) === 0 || $normalize($entry) === $normalizedSegment) {
                if (is_dir($current . DIRECTORY_SEPARATOR . $entry)) {
                    $found = $entry;
                    break;
                }
            }
        }
        if ($found === null) {
            return null;
        }
        $current .= DIRECTORY_SEPARATOR . $found;
    }
    return null;
}
$resolved = resolveSegments($base, $parts, $normalize);
if ($resolved !== null && is_file($resolved)) {
    require_once $resolved;
    class_exists($class, false);
}
