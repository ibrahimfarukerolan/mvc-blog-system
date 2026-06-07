<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Categories</h2>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
        <a href="/mvc-blog-system/public/index.php/categories/create" class="btn btn-primary">
            Add Category
        </a>
    <?php endif; ?>
</div>

<?php if (empty($categories)): ?>
    <div class="alert alert-info">No categories found.</div>
<?php else: ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slug</th>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= htmlspecialchars($category['id']) ?></td>
                    <td><?= htmlspecialchars($category['name']) ?></td>
                    <td><?= htmlspecialchars($category['slug']) ?></td>

                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
                        <td>
                            <a href="/mvc-blog-system/public/index.php/categories/edit?id=<?= $category['id'] ?>" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a 
                                href="/mvc-blog-system/public/index.php/categories/delete?id=<?= $category['id'] ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this category?')">
                                Delete
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>