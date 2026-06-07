<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4">Edit Category</h2>

        <form method="POST" action="/mvc-blog-system/public/index.php/categories/update">
            <input type="hidden" name="id" value="<?= htmlspecialchars($category['id']) ?>">

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-control" 
                    value="<?= htmlspecialchars($category['name']) ?>" 
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="/mvc-blog-system/public/index.php/categories" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>