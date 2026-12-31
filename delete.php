<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
// Padam melalui POST sahaja, bukan pautan | Delete through POST only, not a link
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 redirectTo('index.php');
}
