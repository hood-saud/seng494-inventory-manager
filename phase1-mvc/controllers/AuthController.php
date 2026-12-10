<?php

class AuthController
{
    public function __construct(private PDO $db) {}

    public function login(): void
    {
        $error = '';
        $email = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            check_csrf();
            $email = text_input('email', $_POST);
            $password = $_POST['password'] ?? '';
            $user = is_string($password) && strlen($password) <= 72 && ! str_contains($password, "\0")
                ? (new User($this->db))->authenticate($email, $password) : false;
            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                unset($_SESSION['csrf']);
                redirect('products.index');
            }
            http_response_code(422);
            $error = 'Login failed. Check your details, or wait one minute after repeated attempts.';
        }
        render('auth/login', compact('error', 'email') + ['title' => 'Sign in']);
    }

    public function logout(): never
    {
        require_login();
        check_csrf();
        $_SESSION = [];
        $params = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $params['path'], 'secure' => $params['secure'], 'httponly' => true, 'samesite' => 'Lax']);
        session_destroy();
        redirect('login');
    }
}
