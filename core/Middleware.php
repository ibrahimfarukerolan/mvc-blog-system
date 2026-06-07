<?php

class Middleware
{
    public static function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: /mvc-blog-system/public/index.php/login");
            exit;
        }
    }

    public static function requireAdmin()
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] !== 'admin'
        ) {
            die("Access Denied");
        }
    }
}