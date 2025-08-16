<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php
$stats = [
  'posts' => $mysqli->query("SELECT COUNT(*) c FROM posts")->fetch_assoc()['c'] ?? 0,
  'categories' => $mysqli->query("SELECT COUNT(*) c FROM categories")->fetch_assoc()['c'] ?? 0,
  'users' => $mysqli->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'] ?? 0,
];
?>
<div class="row g-3">
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><h5>Posts</h5><div class="display-6"><?= (int)$stats['posts'] ?></div></div></div></div>
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><h5>Categories</h5><div class="display-6"><?= (int)$stats['categories'] ?></div></div></div></div>
  <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><h5>Users</h5><div class="display-6"><?= (int)$stats['users'] ?></div></div></div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
