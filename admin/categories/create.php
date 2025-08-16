<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? '');
  $slug = slugify($name);
  $stmt = $mysqli->prepare("INSERT INTO categories(name,slug) VALUES(?,?)");
  $stmt->bind_param("ss", $name, $slug);
  if ($stmt->execute()) { redirect('/admin/categories/index.php'); }
  else { echo '<div class="alert alert-danger">Failed to create</div>'; }
}
?>
<h3>New Category</h3>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input class="form-control" name="name" required>
  </div>
  <button class="btn btn-success">Save</button>
  <a class="btn btn-secondary" href="index.php">Cancel</a>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
