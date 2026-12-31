<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Read: JOIN, WHERE dan ORDER BY | JOIN, WHERE and ORDER BY
$keyword = trim((string) filter_input(INPUT_GET, 'q'));
$query = $pdo->prepare(
 'SELECT e.id, e.code, e.name, e.quantity, c.name AS category
  FROM equipment e
  JOIN categories c ON c.id = e.category_id
  WHERE e.name LIKE ? OR c.name LIKE ?
  ORDER BY e.name'
);
$query->execute(["%$keyword%", "%$keyword%"]);
$messages = [
 'saved' => 'Rekod telah disimpan.',
 'deleted' => 'Rekod telah dipadam.',
 'in_use' => 'Tidak boleh dipadam: peralatan ini ada rekod pinjaman.',
];

$status = (string) filter_input(INPUT_GET, 'status');

$title = 'Senarai Peralatan';
require __DIR__ . '/header.php';
?>
<?php if (isset($messages[$status])): ?>
<p class="alert alert-info"><?= $messages[$status] ?></p>
<?php endif; ?>
<form class="d-flex gap-2 mb-3">
  <input name="q" class="form-control" placeholder="Cari" value="<?= escape($keyword) ?>">
  <button class="btn btn-secondary">Cari</button>
  <a href="form.php" class="btn btn-primary">Tambah</a>
</form>