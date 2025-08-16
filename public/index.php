<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';
$page_title = "Home";
require_once __DIR__ . '/../partials/header.php';

$per_page = 6;
$page = max(1, (int)($_GET['p'] ?? 1));
$offset = ($page - 1) * $per_page;

$where = "WHERE posts.status='published'";
$params = [];
if (!empty($_GET['category'])) {
    $cat = $_GET['category'];
    $where .= " AND c.slug = ?";
    $params[] = $cat;
}

$sql_count = "SELECT COUNT(*) FROM posts JOIN categories c ON posts.category_id=c.id $where";
$stmt = $mysqli->prepare($sql_count);
if ($params) { $stmt->bind_param(str_repeat('s', count($params)), ...$params); }
$stmt->execute();
$stmt->bind_result($total);
$stmt->fetch();
$stmt->close();

$sql = "SELECT posts.id, posts.title, posts.slug, LEFT(posts.body, 220) as excerpt, posts.image, posts.created_at,
               c.name as category, u.name as author
        FROM posts
        JOIN categories c ON posts.category_id=c.id
        JOIN users u ON posts.user_id=u.id
        $where
        ORDER BY posts.created_at DESC
        LIMIT ? OFFSET ?";
if ($params) {
    $types = str_repeat('s', count($params)) . "ii";
    $stmt = $mysqli->prepare(str_replace(" LIMIT ? OFFSET ?", "", $sql));
    // fallback: MySQLi can't bind for LIMIT/OFFSET easily with unioned types; do manual
    $sql = $mysqli->real_escape_string(str_replace("?", "'%s'", $sql));
}
$stmt = $mysqli->prepare("SELECT posts.id, posts.title, posts.slug, LEFT(posts.body,220) excerpt, posts.image, posts.created_at,
               c.name category, u.name author
        FROM posts
        JOIN categories c ON posts.category_id=c.id
        JOIN users u ON posts.user_id=u.id
        $where
        ORDER BY posts.created_at DESC
        LIMIT ? OFFSET ?");
if ($params) {
    // Only category filter param
    $stmt = $mysqli->prepare("SELECT posts.id, posts.title, posts.slug, LEFT(posts.body,220) excerpt, posts.image, posts.created_at,
               c.name category, u.name author
        FROM posts
        JOIN categories c ON posts.category_id=c.id
        JOIN users u ON posts.user_id=u.id
        $where
        ORDER BY posts.created_at DESC
        LIMIT ? OFFSET ?");
    $stmt->bind_param("sii", $params[0], $per_page, $offset);
} else {
    $stmt->bind_param("ii", $per_page, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<div class="row g-4">
<?php while($post = $result->fetch_assoc()): ?>
  <div class="col-md-6 col-lg-4">
    <div class="card h-100 shadow-sm">
      <?php if (!empty($post['image'])): ?>
      <img src="/public/uploads/<?= e($post['image']) ?>" class="card-img-top" alt="<?= e($post['title']) ?>">
      <?php endif; ?>
      <div class="card-body">
        <span class="badge text-bg-secondary"><?= e($post['category']) ?></span>
        <h5 class="card-title mt-2"><a href="/public/post.php?slug=<?= e($post['slug']) ?>" class="link-dark text-decoration-none"><?= e($post['title']) ?></a></h5>
        <p class="card-text"><?= e($post['excerpt']) ?>...</p>
      </div>
      <div class="card-footer small text-muted">
        By <?= e($post['author']) ?> — <?= e(date('M j, Y', strtotime($post['created_at']))) ?>
      </div>
    </div>
  </div>
<?php endwhile; $stmt->close(); ?>
</div>
<?php
$pages = max(1, ceil($total / $per_page));
if ($pages > 1): ?>
<nav class="mt-4" aria-label="Pagination">
  <ul class="pagination justify-content-center">
    <?php for($i=1;$i<=$pages;$i++): ?>
      <li class="page-item <?= $i===$page?'active':'' ?>"><a class="page-link" href="?p=<?= $i ?>"><?= $i ?></a></li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
