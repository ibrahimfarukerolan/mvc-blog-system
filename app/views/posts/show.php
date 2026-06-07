<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<?php if (!$post): ?>
    <div class="alert alert-danger">Post not found.</div>
<?php else: ?>
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">
                <?= htmlspecialchars($post['title']) ?>
            </h1>

            <p class="text-muted">
                By <?= htmlspecialchars($post['username']) ?>
                <?php if ($post['category_name']): ?>
                    | Category: <?= htmlspecialchars($post['category_name']) ?>
                <?php endif; ?>
                | <?= htmlspecialchars($post['created_at']) ?>
            </p>

            <hr>

            <p class="lead">
                <?= nl2br(htmlspecialchars($post['excerpt'])) ?>
            </p>

            <div>
                <?= nl2br(htmlspecialchars($post['content'])) ?>
            </div>

            <div class="mt-4">
    <a href="/mvc-blog-system/public/index.php/posts" class="btn btn-secondary">
        Back to Posts
    </a>

    <?php if (
        isset($_SESSION['user']) &&
        (
            $_SESSION['user']['role'] === 'admin' ||
            $_SESSION['user']['id'] == $post['user_id']
        )
    ): ?>
        <a href="/mvc-blog-system/public/index.php/posts/edit?id=<?= $post['id'] ?>" class="btn btn-warning">
            Edit
        </a>

        <a 
           href="/mvc-blog-system/public/index.php/posts/delete?id=<?= $post['id'] ?>"
   class="btn btn-danger"
   onclick="return confirm('Are you sure you want to delete this post?')">
            Delete
        </a>
    <?php endif; ?>
</div>
        </div>
    </div>
<?php endif; ?>

<hr class="my-5">

<h3>Comments</h3>

<?php if (isset($_SESSION['user'])): ?>
    <form method="POST" action="/mvc-blog-system/public/index.php/comments/store" class="mb-4">
        <input type="hidden" name="post_id" value="<?= htmlspecialchars($post['id']) ?>">

        <div class="mb-3">
            <label class="form-label">Add Comment</label>
            <textarea name="content" class="form-control" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit Comment</button>
    </form>
<?php else: ?>
    <div class="alert alert-info">
        Please login to comment.
    </div>
<?php endif; ?>

<?php if (empty($comments)): ?>
    <div class="alert alert-secondary">No comments yet.</div>
<?php else: ?>
    <?php foreach ($comments as $comment): ?>
        <div class="card mb-3">
            <div class="card-body">
                <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>

                <small class="text-muted">
                    By <?= htmlspecialchars($comment['username']) ?>
                    on <?= htmlspecialchars($comment['created_at']) ?>
                </small>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>