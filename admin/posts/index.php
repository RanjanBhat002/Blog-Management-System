<?php require_once __DIR__ . '/../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Posts</h3>
  <a href="create.php" class="btn btn-primary">New Post</a>
</div>
<?php
$res = $mysqli->query("SELECT p.id, p.title, p.slug, c.name category, p.status, p.created_at FROM posts p JOIN categories c ON p.category_id=c.id ORDER BY p.created_at DESC");
?>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Created</th><th></th></tr></thead>
  <tbody>
  <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?= e($row['title']) ?></td>
      <td><?= e($row['category']) ?></td>
      <td><span class="badge bg-<?= $row['status']==='published'?'success':'secondary' ?>"><?= e($row['status']) ?></span></td>
      <td><?= e($row['created_at']) ?></td>
      <td class="text-end">
        <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
        <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this post?')">Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
