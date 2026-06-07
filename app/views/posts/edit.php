<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4">Edit Post</h2>

        <form method="POST" action="/mvc-blog-system/public/index.php/posts/update">
            <input type="hidden" name="id" value="<?= htmlspecialchars($post['id']) ?>">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input 
                    type="text" 
                    name="title" 
                    class="form-control" 
                    value="<?= htmlspecialchars($post['title']) ?>" 
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Excerpt</label>
                <textarea name="excerpt" class="form-control" rows="3"><?= htmlspecialchars($post['excerpt']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="8" required><?= htmlspecialchars($post['content']) ?></textarea>
            </div>

            <div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        <option value="">No Category</option>

        <?php foreach ($categories as $category): ?>
            <option 
                value="<?= htmlspecialchars($category['id']) ?>"
                <?= $post['category_id'] == $category['id'] ? 'selected' : '' ?>
            >
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="/mvc-blog-system/public/index.php/posts/show?id=<?= $post['id'] ?>" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>