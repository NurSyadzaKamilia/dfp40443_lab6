<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// LEFT JOIN mengekalkan kategori tanpa peralatan | keeps categories without equipment
$rows = $pdo->query(
 'SELECT c.name, COUNT(e.id) AS types, COALESCE(SUM(e.quantity), 0) AS units
 FROM categories c
 LEFT JOIN equipment e ON e.category_id = c.id
 GROUP BY c.id, c.name
 ORDER BY units DESC'
)->fetchAll();

// Top 5 most borrowed items
$topItems = $pdo->query(
    'SELECT e.name,
            COALESCE(SUM(li.quantity), 0) AS total_borrowed
     FROM equipment e
     LEFT JOIN loan_items li ON li.equipment_id = e.id
     GROUP BY e.id, e.name
     ORDER BY total_borrowed DESC
     LIMIT 5'
)->fetchAll();

$title = 'Laporan Mengikut Kategori';
require __DIR__ . '/header.php';
?>
<table class="table">
 <tr><th>Kategori</th><th>Jenis peralatan</th><th>Jumlah unit</th></tr>
 <?php foreach ($rows as $row): ?>
 <tr>
 <td><?= escape($row['name']) ?></td>
 <td><?= $row['types'] ?></td>
 <td><?= $row['units'] ?></td>
 </tr>
 <?php endforeach; ?>
</table>

<h2 class="mt-4">Top 5 Most Borrowed Items</h2>

<table class="table">
    <tr>
        <th>Equipment Name</th>
        <th>Total Borrowed</th>
    </tr>

    <?php foreach ($topItems as $item): ?>
    <tr>
        <td><?= escape($item['name']) ?></td>
        <td><?= $item['total_borrowed'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>