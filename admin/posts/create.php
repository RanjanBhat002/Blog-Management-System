<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = slugify($title);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'draft';
    $body = $_POST['body'] ?? '';
    $user_id = current_user()['id'];
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $imageName = bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $imageName);
    }
    $stmt = $mysqli->prepare("INSERT INTO posts(user_id,category_id,title,slug,body,image,status) VALUES(?,?,?,?,?,?,?)");
    $stmt->bind_param("iisssss", $user_id, $category_id, $title, $slug, $body, $imageName, $status);
    if ($stmt->execute()) { redirect('/admin/posts/index.php'); }
    else { echo '<div class="alert alert-danger">Failed to save post</div>'; }
}
$cats = $mysqli->query("SELECT id,name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<h3>New Post</h3>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Category</label>
    <select class="form-select" name="category_id" required>
      <option value="">Select category</option>
      <?php foreach($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Body</label>
    <textarea class="form-control summernote" name="body" rows="8"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" class="form-control" name="image" accept="image/*">
  </div>
  <div class="mb-3">
    <label class="form-label">Status</label>
    <select class="form-select" name="status">
      <option value="published">Published</option>
      <option value="draft">Draft</option>
    </select>
  </div>
  <button class="btn btn-success">Save</button>
  <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
