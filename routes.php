<?php

// Home
$router->get('/', 'HomeController', 'index');

// Authentication
$router->get('/register', 'AuthController', 'showRegister');
$router->post('/register', 'AuthController', 'register');

$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');

$router->get('/logout', 'AuthController', 'logout');
$router->get('/dashboard', 'DashboardController', 'index');

// Posts
$router->get('/posts', 'PostController', 'index');
$router->get('/posts/create', 'PostController', 'create');
$router->post('/posts/store', 'PostController', 'store');
$router->get('/posts/show', 'PostController', 'show');
$router->get('/posts/edit', 'PostController', 'edit');
$router->post('/posts/update', 'PostController', 'update');
$router->get('/posts/delete', 'PostController', 'delete');

// Categories
$router->get('/categories', 'CategoryController', 'index');
$router->get('/categories/create', 'CategoryController', 'create');
$router->post('/categories/store', 'CategoryController', 'store');
$router->get('/categories/edit', 'CategoryController', 'edit');
$router->post('/categories/update', 'CategoryController', 'update');
$router->get('/categories/delete', 'CategoryController', 'delete');
$router->post('/comments/store', 'CommentController', 'store');
$router->get('/admin/dashboard', 'AdminController', 'dashboard');
$router->get('/profile/change-password', 'ProfileController', 'changePassword');
$router->post('/profile/update-password', 'ProfileController', 'updatePassword');