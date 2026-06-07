<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Published Posts</h2>

    <?php if (isset($_SESSION['user'])): ?>
        <a href="/mvc-blog-system/public/index.php/posts/create" class="btn btn-primary">
            Create Post
        </a>
    <?php endif; ?>
</div>

<?php if (empty($posts)): ?>
    <div class="alert alert-info">No published posts yet.</div>
<?php else: ?>
    <div class="row">
        <?php foreach ($posts as $post): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 p-2">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?= htmlspecialchars($post['title']) ?>
                        </h5>

                        <p class="card-text">
                            <?= htmlspecialchars($post['excerpt']) ?>
                        </p>

                        <p class="text-muted small">
                            By <?= htmlspecialchars($post['username']) ?>
                            <?php if ($post['category_name']): ?>
                                | <?= htmlspecialchars($post['category_name']) ?>
                            <?php endif; ?>
                        </p>

                        <a href="/mvc-blog-system/public/index.php/posts/show?id=<?= $post['id'] ?>" class="btn btn-outline-primary">
                            Read More
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>