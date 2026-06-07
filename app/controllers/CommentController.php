<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Middleware.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../models/Comment.php';

class CommentController extends Controller
{
    public function store()
    {
        Middleware::requireLogin();

        $post_id = $_POST['post_id'];
        $content = trim($_POST['content']);
        $user_id = $_SESSION['user']['id'];

        if (empty($content)) {
            die("Comment cannot be empty.");
        }

        $commentModel = new Comment();
        $commentModel->create($post_id, $user_id, $content);

Session::setFlash('success', 'Comment added successfully.');

header("Location: /mvc-blog-system/public/index.php/posts/show?id=" . $post_id);
exit;
    }
}