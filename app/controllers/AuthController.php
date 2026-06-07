<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../core/Session.php';

class AuthController extends Controller
{
    public function showRegister()
    {
        $this->view('auth/register');
    }

    public function register()
    {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (strlen($username) < 3) {
    die("Username must be at least 3 characters.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

if (strlen($password) < 6) {
    die("Password must be at least 6 characters.");
}

        $userModel = new User();

        if ($userModel->findByEmail($email)) {
            die("Email already exists.");
        }

        if ($userModel->findByUsername($username)) {
            die("Username already exists.");
        }

       $userModel->create($username, $email, $password);

Session::setFlash('success', 'Account created successfully. Please login.');

header("Location: /mvc-blog-system/public/index.php/login");
exit;
    }

    public function showLogin()
    {
        $this->view('auth/login');
    }

    public function login()
    {
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;

Session::setFlash('success', 'Login successful.');

header("Location: /mvc-blog-system/public/index.php");
            exit;
        }

        die("Invalid email or password.");
    }

    public function logout()
    {
        session_destroy();
session_start();

Session::setFlash('success', 'You have been logged out.');

header("Location: /mvc-blog-system/public/index.php");
        exit;
    }
}