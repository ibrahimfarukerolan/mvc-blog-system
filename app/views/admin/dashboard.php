<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white text-center">
            <div class="card-body">
                <h5>Users</h5>
                <h2><?= htmlspecialchars($users) ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white text-center">
            <div class="card-body">
                <h5>Posts</h5>
                <h2><?= htmlspecialchars($posts) ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark text-center">
            <div class="card-body">
                <h5>Categories</h5>
                <h2><?= htmlspecialchars($categories) ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white text-center">
            <div class="card-body">
                <h5>Comments</h5>
                <h2><?= htmlspecialchars($comments) ?></h2>
            </div>
        </div>
    </div>
</div>

<a href="/mvc-blog-system/public/index.php/categories" class="btn btn-primary">
    Manage Categories
</a>

<a href="/mvc-blog-system/public/index.php/posts" class="btn btn-secondary">
    Manage Posts
</a>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>