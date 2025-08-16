<?php require_once __DIR__ . '/../includes/header.php'; require_admin();
$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("UPDATE users SET role='admin' WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
redirect('/admin/users/index.php');
