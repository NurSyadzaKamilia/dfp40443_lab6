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