<?php

    require_once __DIR__ . '/../config/conn.php';
    require_once __DIR__ . '/../models/user.php';

class AuthController {

    public function login() {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = User::findByEmail($pdo, $email);

        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php?action=dashboard");
        } else {
            echo "Login inválido";
        }
    }

    public function register() {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        User::create($pdo, $name, $email, $password);

        header("Location: index.php");
    }

    public function dashboard() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }

        if ($_SESSION['role'] === 'admin') {
            include "../views/admin.php";
        } else {
            include "../views/dashboard.php";
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
    }
}
?>