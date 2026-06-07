<?php require_once __DIR__ . '/layouts/header.php'; ?>

<div class="hero-section text-center">
    <h1 class="display-4 fw-bold">Welcome to MVC Blog System</h1>

    <p class="lead mt-3">
    Share posts, manage categories, and join discussions in a clean PHP MVC blog platform.
</p>

<div class="mt-4">
    <span class="badge bg-light text-dark fs-6 px-3 py-2">
        Developed by Ibrahim Faruk Erolan 73761
    </span>
</div>

    <div class="mt-4">
        <a href="/mvc-blog-system/public/index.php/posts" class="btn btn-light btn-lg">
            Explore Posts
        </a>

        <?php if (!isset($_SESSION['user'])): ?>
            <a href="/mvc-blog-system/public/index.php/register" class="btn btn-outline-light btn-lg ms-2">
                Join Now
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row text-center">
    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <h4>Write Posts</h4>
            <p>Create draft or published blog posts easily.</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <h4>Use Categories</h4>
            <p>Organize blog content with category management.</p>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card p-4">
            <h4>Join Comments</h4>
            <p>Logged-in users can comment on published posts.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>