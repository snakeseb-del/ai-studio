<?php
namespace AIStudio\Modules\Admin;

class Auth
{
    private string $usersFile;

    public function __construct()
    {
        $dir = __DIR__ . '/../../storage/admin';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $this->usersFile = $dir . '/users.json';
        if (!file_exists($this->usersFile)) {
            // create a default admin user with password 'admin' (change after first login)
            $default = [
                [
                    'username' => 'admin',
                    'password' => password_hash('admin', PASSWORD_DEFAULT)
                ]
            ];
            file_put_contents($this->usersFile, json_encode($default, JSON_PRETTY_PRINT));
        }
    }

    public function loadUsers(): array
    {
        $data = @file_get_contents($this->usersFile);
        if (!$data) return [];
        $arr = json_decode($data, true);
        return is_array($arr) ? $arr : [];
    }

    public function checkCredentials(string $username, string $password): bool
    {
        $users = $this->loadUsers();
        foreach ($users as $u) {
            if ($u['username'] === $username && password_verify($password, $u['password'])) {
                return true;
            }
        }
        return false;
    }

    public function setPassword(string $username, string $newPassword): bool
    {
        $users = $this->loadUsers();
        $updated = false;
        foreach ($users as &$u) {
            if ($u['username'] === $username) {
                $u['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
                $updated = true;
                break;
            }
        }
        if (!$updated) {
            // add new user
            $users[] = ['username' => $username, 'password' => password_hash($newPassword, PASSWORD_DEFAULT)];
        }
        $ok = file_put_contents($this->usersFile, json_encode($users, JSON_PRETTY_PRINT));
        return $ok !== false;
    }
}
