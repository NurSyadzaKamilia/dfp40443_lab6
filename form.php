<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id'); // 0 = rekod baharu | new record
$item = ['code' => '', 'name' => '', 'category_id' => '', 'quantity' => '0'];
$error = '';
if ($id > 0) {
 $query = $pdo->prepare('SELECT * FROM equipment WHERE id = ?');
 $query->execute([$id]);
 $item = $query->fetch();
 if (!$item) {
 redirectTo('index.php');
 }
}
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')
 ->fetchAll(PDO::FETCH_KEY_PAIR);
