<?php
namespace AIStudio\Modules\Admin;

class Controller
{
    public function index(): string
    {
        $this->requireAuth();
        return $this->renderView('index');
    }

    public function adminList(): string
    {
        $this->requireAuth();
        return $this->renderView('admin');
    }

    public function login(): string
    {
        require_once __DIR__ . '/Auth.php';
        $auth = new Auth();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            if ($auth->checkCredentials($username, $password)) {
                session_start();
                $_SESSION['admin_user'] = $username;
                header('Location: /admin');
                exit;
            }
            return $this->renderView('login', ['error' => 'Identifiants invalides']);
        }
        return $this->renderView('login');
    }

    public function logout(): void
    {
        session_start();
        session_unset();
        session_destroy();
        header('Location: /admin/login');
        exit;
    }

    private function requireAuth(): void
    {
        session_start();
        if (empty($_SESSION['admin_user'])) {
            header('Location: /admin/login');
            exit;
        }
    }

    public function changePassword(): string
    {
        $this->requireAuth();
        require_once __DIR__ . '/Auth.php';
        $auth = new Auth();
        session_start();
        $username = $_SESSION['admin_user'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            if (!$username) {
                return $this->renderView('change-password', ['error' => 'Utilisateur non connecté']);
            }
            if (!$auth->checkCredentials($username, $current)) {
                return $this->renderView('change-password', ['error' => 'Mot de passe actuel incorrect']);
            }
            if (empty($new) || $new !== $confirm) {
                return $this->renderView('change-password', ['error' => 'Le nouveau mot de passe est vide ou ne correspond pas']);
            }
            $auth->setPassword($username, $new);
            return $this->renderView('change-password', ['success' => 'Mot de passe changé']);
        }
        return $this->renderView('change-password');
    }

    public function profile(): string
    {
        $this->requireAuth();
        require_once __DIR__ . '/Auth.php';
        $auth = new Auth();
        session_start();
        $username = $_SESSION['admin_user'] ?? null;
        if (!$username) {
            header('Location: /admin/login');
            exit;
        }
        $users = $auth->loadUsers();
        $user = null;
        foreach ($users as $u) {
            if (($u['username'] ?? '') === $username) { $user = $u; break; }
        }
        return $this->renderView('profile', ['user' => $user]);
    }

    private function renderView(string $name, array $vars = []): string
    {
        $path = __DIR__ . '/Views/' . $name . '.php';
        if (file_exists($path)) {
            extract($vars, EXTR_SKIP);
            ob_start();
            include $path;
            return ob_get_clean();
        }
        return "<h1>Admin - {$name}</h1>";
    }
}
