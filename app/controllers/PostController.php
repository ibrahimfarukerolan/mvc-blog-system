<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Middleware.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Comment.php';


class PostController extends Controller
{
    public function index()
    {
        $postModel = new Post();
        $posts = $postModel->getAllPublished();

        $this->view('posts/index', [
            'posts' => $posts
        ]);
    }

    public function create()
{
    Middleware::requireLogin();

    $categoryModel = new Category();
    $categories = $categoryModel->getAll();

    $this->view('posts/create', [
        'categories' => $categories
    ]);
}

    public function store()
    {
        Middleware::requireLogin();

        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        $excerpt = trim($_POST['excerpt']);
        $status = $_POST['status'];

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
        $user_id = $_SESSION['user']['id'];

        if (strlen($title) < 5) {
    die("Title must be at least 5 characters.");
}

if (strlen($content) < 20) {
    die("Content must be at least 20 characters.");
}

        $postModel = new Post();
        $postModel->create($title, $slug, $content, $excerpt, $category_id, $user_id, $status);

Session::setFlash('success', 'Post created successfully.');

header("Location: /mvc-blog-system/public/index.php/posts");
exit;
    }

    public function show()
{
    $id = $_GET['id'];

    $postModel = new Post();
    $post = $postModel->getById($id);

    $commentModel = new Comment();
    $comments = $commentModel->getByPostId($id);

    $this->view('posts/show', [
        'post' => $post,
        'comments' => $comments
    ]);
}

    public function edit()
    {
        Middleware::requireLogin();

        $id = $_GET['id'];

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || !$postModel->canModify($post, $_SESSION['user'])) {
            die("Access denied.");
        }
    $categoryModel = new Category();
    $categories = $categoryModel->getAll();

        $this->view('posts/edit', [
    'post' => $post,
    'categories' => $categories
]);
    }

    public function update()
    {
        Middleware::requireLogin();

        $id = $_POST['id'];

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || !$postModel->canModify($post, $_SESSION['user'])) {
            die("Access denied.");
        }

        $title = trim($_POST['title']);
        $content = trim($_POST['content']);
        $excerpt = trim($_POST['excerpt']);
        $status = $_POST['status'];
        $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

        $postModel->update($id, $title, $slug, $content, $excerpt, $category_id, $status);

Session::setFlash('success', 'Post updated successfully.');

header("Location: /mvc-blog-system/public/index.php/posts/show?id=" . $id);
exit;
    }

    public function delete()
    {
        Middleware::requireLogin();

        $id = $_GET['id'];

        $postModel = new Post();
        $post = $postModel->getById($id);

        if (!$post || !$postModel->canModify($post, $_SESSION['user'])) {
            die("Access denied.");
        }

        $postModel->delete($id);

Session::setFlash('success', 'Post deleted successfully.');

header("Location: /mvc-blog-system/public/index.php/posts");
exit;
    }
}