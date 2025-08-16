<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM categories WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$cat = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$cat) { http_response_code(404); die('Not found'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? '');
  $slug = slugify($name);
  $up = $mysqli->prepare("UPDATE categories SET name=?, slug=? WHERE id=?");
  $up->bind_param("ssi", $name, $slug, $id);
  if ($up->execute()) { redirect('/admin/categories/index.php'); }
  else { echo '<div class="alert alert-danger">Failed to update</div>'; }
}
?>
<h3>Edit Category</h3>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input class="form-control" name="name" value="<?= e($cat['name']) ?>" required>
  </div>
  <button class="btn btn-primary">Update</button>
  <a class="btn btn-secondary" href="index.php">Cancel</a>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
