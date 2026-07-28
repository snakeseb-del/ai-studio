<?php
// Usage: php scripts/admin-user.php list
//        php scripts/admin-user.php add --username=email --password=pass --name="Nom" --role=admin
//        php scripts/admin-user.php delete --username=email
//        php scripts/admin-user.php set-password --username=email --password=newpass

$storage = __DIR__ . '/../storage/admin/users.json';
if (!is_dir(dirname($storage))) {
    mkdir(dirname($storage), 0755, true);
}
if (!file_exists($storage)) {
    file_put_contents($storage, json_encode([], JSON_PRETTY_PRINT));
}

$argv0 = array_shift($argv);
$cmd = array_shift($argv) ?? 'help';

function parseArgs($argv) {
    $out = [];
    foreach ($argv as $a) {
        if (strpos($a, '--') === 0) {
            $p = substr($a, 2);
            $parts = explode('=', $p, 2);
            $out[$parts[0]] = $parts[1] ?? '';
        }
    }
    return $out;
}

$opts = parseArgs($argv);

function loadUsers($storage) {
    $data = @file_get_contents($storage);
    $arr = json_decode($data, true);
    return is_array($arr) ? $arr : [];
}

function saveUsers($storage, $users) {
    return file_put_contents($storage, json_encode($users, JSON_PRETTY_PRINT));
}

switch ($cmd) {
    case 'list':
        $users = loadUsers($storage);
        foreach ($users as $u) {
            echo ($u['username'] ?? '(no-username)') . ' - ' . ($u['role'] ?? '') . ' - ' . ($u['name'] ?? '') . PHP_EOL;
        }
        break;

    case 'add':
        $username = $opts['username'] ?? null;
        $password = $opts['password'] ?? null;
        $name = $opts['name'] ?? '';
        $role = $opts['role'] ?? 'admin';
        if (!$username || !$password) { echo "username and password required\n"; exit(1); }
        $users = loadUsers($storage);
        foreach ($users as $u) { if (($u['username'] ?? '') === $username) { echo "User exists\n"; exit(1); } }
        $users[] = ['username' => $username, 'password' => password_hash($password, PASSWORD_DEFAULT), 'name' => $name, 'role' => $role];
        saveUsers($storage, $users);
        echo "Added $username\n";
        break;

    case 'delete':
        $username = $opts['username'] ?? null;
        if (!$username) { echo "username required\n"; exit(1); }
        $users = loadUsers($storage);
        $users = array_filter($users, function($u) use ($username) { return ($u['username'] ?? '') !== $username; });
        saveUsers($storage, array_values($users));
        echo "Deleted $username\n";
        break;

    case 'set-password':
    case 'set-password':
    case 'set-password':
        $username = $opts['username'] ?? null;
        $password = $opts['password'] ?? null;
        if (!$username || !$password) { echo "username and password required\n"; exit(1); }
        $users = loadUsers($storage);
        $found = false;
        foreach ($users as &$u) {
            if (($u['username'] ?? '') === $username) { $u['password'] = password_hash($password, PASSWORD_DEFAULT); $found = true; break; }
        }
        if (!$found) { echo "User not found\n"; exit(1); }
        saveUsers($storage, $users);
        echo "Password updated for $username\n";
        break;

    default:
        echo "Usage: php scripts/admin-user.php [list|add|delete|set-password] --username=... --password=...\n";
        break;
}
