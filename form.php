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

 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach (['code', 'name', 'category_id', 'quantity'] as $field) {
    $item[$field] = trim((string) filter_input(INPUT_POST, $field));
  }
  $values = [$item['code'], $item['name'], $item['category_id'], $item['quantity']];
     if ($item['code'] === '' || $item['name'] === '' || !ctype_digit($item['quantity'])
     || !isset($categories[$item['category_id']])) {
  $error = 'Lengkapkan semua medan dengan betul.';
  } else {
    $sql = $id > 0
      ? 'UPDATE equipment SET code = ?, name = ?, category_id = ?, quantity = ?
          WHERE id = ?'
      : 'INSERT INTO equipment (code, name, category_id, quantity)
          VALUES (?, ?, ?, ?)';
    try {
      $pdo->prepare($sql)->execute($id > 0 ? [...$values, $id] : $values);
         redirectTo('index.php?status=saved');
      } catch (PDOException $exception) {
         error_log($exception->getMessage());
         $error = $exception->errorInfo[1] === 1062 // Duplicate entry
             ? 'Kod ini telah digunakan.' : 'Rekod tidak dapat disimpan.';
      }
   }
}