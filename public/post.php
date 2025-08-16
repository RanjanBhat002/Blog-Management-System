<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
$slug = $_GET['slug'] ?? null;
if (!$slug) { redirect('/public/index.php'); }

$stmt = $mysqli->prepare("SELECT posts.*, c.name category, u.name author FROM posts 
  JOIN categories c ON posts.category_id=c.id
  JOIN users u ON posts.user_id=u.id
  WHERE posts.slug = ? AND posts.status='published' LIMIT 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$post) { http_response_code(404); die('Post not found'); }

$page_title = $post['title'];
require_once __DIR__ . '/../partials/header.php';
?>
<article class="mx-auto" style="max-width: 760px;">
  <h1 class="mb-2"><?= e($post['title']) ?></h1>
  <div class="text-muted small mb-3">By <?= e($post['author']) ?> · <?= e(date('M j, Y', strtotime($post['created_at']))) ?> · <span class="badge text-bg-secondary"><?= e($post['category']) ?></span></div>
  <?php if (!empty($post['image'])): ?>
    <img src="/public/uploads/<?= e($post['image']) ?>" class="img-fluid rounded mb-3" alt="<?= e($post['title']) ?>">
  <?php endif; ?>
  <div><?= $post['body'] ?></div>
</article>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
