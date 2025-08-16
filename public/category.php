<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
$slug = $_GET['slug'] ?? null;
if (!$slug) redirect('/public/index.php');

$stmt = $mysqli->prepare("SELECT * FROM categories WHERE slug=? LIMIT 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$category) { http_response_code(404); die('Category not found'); }
$page_title = "Category: " . $category['name'];
require_once __DIR__ . '/../partials/header.php';

$stmt = $mysqli->prepare("SELECT posts.id, posts.title, posts.slug, LEFT(posts.body,200) excerpt, posts.image, posts.created_at,
u.name author FROM posts JOIN users u ON posts.user_id=u.id WHERE posts.category_id=? AND posts.status='published' ORDER BY created_at DESC");
$stmt->bind_param("i", $category['id']);
$stmt->execute();
$res = $stmt->get_result();
?>
<h2 class="mb-3">Category: <?= e($category['name']) ?></h2>
<div class="row g-4">
<?php while($p = $res->fetch_assoc()): ?>
  <div class="col-md-6 col-lg-4">
    <div class="card h-100 shadow-sm">
      <?php if (!empty($p['image'])): ?><img src="/public/uploads/<?= e($p['image']) ?>" class="card-img-top"><?php endif; ?>
      <div class="card-body">
        <h5 class="card-title"><a class="link-dark text-decoration-none" href="/public/post.php?slug=<?= e($p['slug']) ?>"><?= e($p['title']) ?></a></h5>
        <p class="card-text"><?= e($p['excerpt']) ?>...</p>
      </div>
      <div class="card-footer small text-muted">By <?= e($p['author']) ?> — <?= e(date('M j, Y', strtotime($p['created_at']))) ?></div>
    </div>
  </div>
<?php endwhile; ?>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
