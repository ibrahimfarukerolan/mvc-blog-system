<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Middleware.php';
require_once __DIR__ . '/../../core/Session.php';
require_once __DIR__ . '/../models/Category.php';

class CategoryController extends Controller
{
    public function index()
    {
        Middleware::requireLogin();

        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $this->view('categories/index', [
            'categories' => $categories
        ]);
    }

    public function create()
    {
        Middleware::requireAdmin();

        $this->view('categories/create');
    }

    public function store()
    {
        Middleware::requireAdmin();

        $name = trim($_POST['name']);
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $categoryModel = new Category();
        $categoryModel->create($name, $slug);

        header("Location: /mvc-blog-system/public/index.php/categories");
        exit;
    }

    public function edit()
    {
        Middleware::requireAdmin();

        $id = $_GET['id'];

        $categoryModel = new Category();
        $category = $categoryModel->getById($id);

        $this->view('categories/edit', [
            'category' => $category
        ]);
    }

    public function update()
    {
        Middleware::requireAdmin();

        $id = $_POST['id'];
        $name = trim($_POST['name']);
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $categoryModel = new Category();
        $categoryModel->update($id, $name, $slug);

        header("Location: /mvc-blog-system/public/index.php/categories");
        exit;
    }

    public function delete()
{
    Middleware::requireAdmin();

    $id = $_GET['id'];

    $categoryModel = new Category();

    if ($categoryModel->hasPosts($id)) {

        Session::setFlash(
            'error',
            'You cannot delete this category because it is assigned to one or more posts.'
        );

        header("Location: /mvc-blog-system/public/index.php/categories");
        exit;
    }

    $categoryModel->delete($id);

    Session::setFlash(
        'success',
        'Category deleted successfully.'
    );

    header("Location: /mvc-blog-system/public/index.php/categories");
    exit;
}
}