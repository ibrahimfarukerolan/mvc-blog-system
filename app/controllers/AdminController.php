<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Middleware.php';
require_once __DIR__ . '/../../core/Database.php';

class AdminController extends Controller
{
    public function dashboard()
    {
        Middleware::requireAdmin();

        $database = new Database();
        $db = $database->connect();

        $users = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $posts = $db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
        $categories = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        $comments = $db->query("SELECT COUNT(*) FROM comments")->fetchColumn();

        $this->view('admin/dashboard', [
            'users' => $users,
            'posts' => $posts,
            'categories' => $categories,
            'comments' => $comments
        ]);
    }
}