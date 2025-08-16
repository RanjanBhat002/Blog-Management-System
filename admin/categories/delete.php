<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("DELETE FROM categories WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
redirect('/admin/categories/index.php');
