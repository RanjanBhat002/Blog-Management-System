<?php require_once __DIR__ . '/../includes/header.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$exists = $mysqli->prepare("SELECT * FROM posts WHERE id=?");
$exists->bind_param("i", $id);
$exists->execute();
$post = $exists->get_result()->fetch_assoc();
$exists->close();
if (!$post) { http_response_code(404); die('Post not found'); }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = slugify($title);
    $category_id = (int)($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'draft';
    $body = $_POST['body'] ?? '';
    $imageName = $post['image'];
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $imageName = bin2hex(random_bytes(8)) . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../../public/uploads/' . $imageName);
    }
    $stmt = $mysqli->prepare("UPDATE posts SET category_id=?, title=?, slug=?, body=?, image=?, status=?, updated_at=NOW() WHERE id=?");
    $stmt->bind_param("isssssi", $category_id, $title, $slug, $body, $imageName, $status, $id);
    if ($stmt->execute()) { redirect('/admin/posts/index.php'); }
    else { echo '<div class="alert alert-danger">Failed to update post</div>'; }
}
$cats = $mysqli->query("SELECT id,name FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
?>
<h3>Edit Post</h3>
<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input class="form-control" name="title" value="<?= e($post['title']) ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Category</label>
    <select class="form-select" name="category_id" required>
      <?php foreach($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $c['id']==$post['category_id']?'selected':'' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Body</label>
    <textarea class="form-control summernote" name="body" rows="8"><?= e($post['body']) ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Image</label>
    <input type="file" class="form-control" name="image" accept="image/*">
    <?php if ($post['image']): ?><img src="/public/uploads/<?= e($post['image']) ?>" class="img-fluid mt-2" style="max-height:120px"><?php endif; ?>
  </div>
  <div class="mb-3">
    <label class="form-label">Status</label>
    <select class="form-select" name="status">
      <option value="published" <?= $post['status']==='published'?'selected':'' ?>>Published</option>
      <option value="draft" <?= $post['status']==='draft'?'selected':'' ?>>Draft</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
  <a href="index.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
