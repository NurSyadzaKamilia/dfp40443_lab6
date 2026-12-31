<?php
require_once '../db.php';
require_once '../helpers.php';

$title = 'Category List';

$query = $pdo->query(
    'SELECT * FROM categories ORDER BY name'
);

$base = '../';
require '../header.php';
?>

<a href="form.php" class="btn btn-primary mb-3">
    Add Category
</a>

<?php if (($_GET['status'] ?? '') === 'deleted'): ?>
    <div class="alert alert-success">Kategori berjaya dipadam.</div>
<?php elseif (($_GET['status'] ?? '') === 'in_use'): ?>
    <div class="alert alert-danger">Kategori tidak boleh dipadam kerana masih mempunyai peralatan!</div>
<?php endif; ?>

<table class="table table-bordered">

    <tr>
        <th>ID</th>
        <th>Category Name</th>
        <th>Action</th>
    </tr>

    <?php foreach ($query as $category): ?>
    <tr>
        <td><?= escape($category['id']) ?></td>
        <td><?= escape($category['name']) ?></td>

        <td>
            <a href="form.php?id=<?= $category['id'] ?>">
                Edit
            </a>

            <form method="post" action="delete.php">
                <button name="id"
                        value="<?= $category['id'] ?>"
                        class="btn btn-link">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?php require '../footer.php'; ?>