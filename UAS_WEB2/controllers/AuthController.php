<?php
namespace App\Controllers;

use App\Models\User;
use BladeOne\BladeOne;

class AuthController
{
    protected $blade;
    protected $pdo;

    public function __construct()
    {
        $this->blade = new BladeOne(__DIR__ . '/../views', __DIR__ . '/../cache');
        $this->pdo   = require __DIR__ . '/../config/database.php';
    }

    private function redirectIfLoggedIn()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
    }

    private function generateCsrfToken()
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    private function verifyCsrf()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf'] ?? '';
            if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
                die('Invalid CSRF token');
            }
        }
    }

    public function login()
    {
        $this->redirectIfLoggedIn();
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $email    = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            if ($email && $password) {
                $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                if ($user && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role']    = $user['role'];
                    header('Location: /');
                    exit;
                }
                $error = 'Email atau kata sandi salah.';
            } else {
                $error = 'Silakan isi semua field.';
            }
        }
        echo $this->blade->run('auth.login', [
            'error' => $error,
            'csrf'  => $this->generateCsrfToken(),
        ]);
    }

    public function register()
    {
        $this->redirectIfLoggedIn();
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $name  = trim($_POST['name'] ?? '');
            $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
            $pass  = $_POST['password'] ?? '';
            $role  = $_POST['role'] ?? 'customer';
            if ($name && $email && $pass) {
                $hash = password_hash($pass, PASSWORD_BCRYPT);
                $stmt = $this->pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
                $stmt->execute([$name, $email, $hash, $role]);
                header('Location: /login');
                exit;
            } else {
                $error = 'Semua field wajib diisi.';
            }
        }
        echo $this->blade->run('auth.register', [
            'error' => $error,
            'csrf'  => $this->generateCsrfToken(),
        ]);
    }

    public function logout()
    {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
?>
