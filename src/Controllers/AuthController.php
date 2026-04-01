<?php

class AuthController {
    public function showLogin(): void {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/tasks');
            exit;
        }
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require ROOT_PATH . '/src/Views/auth/login.php';
    }

    public function login(): void {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'All fields are required.';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $user = User::verify($email, $password);
        if (!$user) {
            $_SESSION['error'] = 'Invalid email or password.';
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: ' . BASE_URL . '/tasks');
        exit;
    }

    public function showRegister(): void {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/tasks');
            exit;
        }
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require ROOT_PATH . '/src/Views/auth/register.php';
    }

    public function register(): void {
        $name     = trim($_POST['name'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'All fields are required.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email address.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Password must be at least 6 characters.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['error'] = 'Passwords do not match.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        if (User::emailExists($email)) {
            $_SESSION['error'] = 'Email already registered.';
            header('Location: ' . BASE_URL . '/register');
            exit;
        }

        $user = User::create($name, $email, $password);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: ' . BASE_URL . '/tasks');
        exit;
    }

    public function logout(): void {
        session_destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
