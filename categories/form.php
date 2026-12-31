<?php
require_once '../db.php';
require_once '../helpers.php';

$id = (int) filter_input(INPUT_GET, 'id');

$name = '';
$error = '';

if ($id > 0) {
    $query = $pdo->prepare(
        'SELECT * FROM categories WHERE id = ?'
    );

    $query->execute([$id]);
    $category = $query->fetch();

    if (!$category) {
        redirectTo('index.php');
    }

    $name = $category['name'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim((string) filter_input(INPUT_POST, 'name'));

    if ($name === '') {
        $error = 'Please enter category name.';
    } else {

        $sql = $id > 0
            ? 'UPDATE categories SET name = ? WHERE id = ?'
            : 'INSERT INTO categories (name) VALUES (?)';

        try {
            $stmt = $pdo->prepare($sql);

            $stmt->execute(
                $id > 0 ? [$name, $id] : [$name]
            );

            redirectTo('index.php');

        } catch (PDOException $exception) {
            $error = 'Unable to save category.';
        }
    }
}

$title = $id > 0 ? 'Update Category' : 'Add Category';

$base = '../';
require '../header.php';
?>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger"><?= escape($error) ?></p>
<?php endif; ?>

<form method="post" class="col-md-6">

    <label class="form-label">Category Name</label>

    <input type="text"
           name="name"
           class="form-control mb-3"
           value="<?= escape($name) ?>">

    <button class="btn btn-primary">Save</button>

</form>

<?php require '../footer.php'; ?>