<?php require_once __DIR__ . '/../includes/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Categories</h3>
  <a href="create.php" class="btn btn-primary">New Category</a>
</div>
<?php $res = $mysqli->query("SELECT * FROM categories ORDER BY name"); ?>
<table class="table table-striped align-middle">
  <thead><tr><th>Name</th><th>Slug</th><th></th></tr></thead>
  <tbody>
  <?php while($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?= e($row['name']) ?></td>
      <td><?= e($row['slug']) ?></td>
      <td class="text-end">
        <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
        <a href="delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?')">Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
