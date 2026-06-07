<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MVC Blog System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
          href="/mvc-blog-system/public/assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <main class="container">

        <a class="navbar-brand"
           href="/mvc-blog-system/public/index.php">
            MVC Blog
        </a>

        <div class="navbar-nav ms-auto">

            <a class="nav-link"
               href="/mvc-blog-system/public/index.php">
                <i class="bi bi-house"></i> Home
            </a>

            <a class="nav-link"
               href="/mvc-blog-system/public/index.php/posts">
                <i class="bi bi-file-earmark-text"></i> Posts
            </a>

            <a class="nav-link"
               href="/mvc-blog-system/public/index.php/categories">
                <i class="bi bi-grid"></i> Categories
            </a>

            <?php if (isset($_SESSION['user'])): ?>

                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <a class="nav-link"
                       href="/mvc-blog-system/public/index.php/admin/dashboard">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                <?php endif; ?>

                <a class="nav-link"
                   href="/mvc-blog-system/public/index.php/profile/change-password">
                    <i class="bi bi-key"></i> Change Password
                </a>

                <span class="nav-link">
                    <span class="badge bg-info text-dark">
                        <?= htmlspecialchars($_SESSION['user']['username']) ?>
                    </span>
                </span>

                <a class="nav-link"
                   href="/mvc-blog-system/public/index.php/logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

            <?php else: ?>

                <a class="nav-link"
                   href="/mvc-blog-system/public/index.php/login">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>

                <a class="nav-link"
                   href="/mvc-blog-system/public/index.php/register">
                    <i class="bi bi-person-plus"></i> Register
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>

<div class="container">

    <?php if (class_exists('Session') && $message = Session::getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (class_exists('Session') && $message = Session::getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>