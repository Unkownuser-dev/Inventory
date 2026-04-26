<?php
require_once 'config/auth.php';
requireLogin();
require_once 'config/db.php';

$id = (int)($_GET['id'] ?? 0);
$db = getDB();

$stmt = $db->prepare("SELECT name FROM products WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if ($p) {
    $del = $db->prepare("DELETE FROM products WHERE id = ?");
    $del->bind_param('i', $id);
    $del->execute();
    $_SESSION['flash'] = "Product \"{$p['name']}\" deleted.";
}

header('Location: products.php');
exit;