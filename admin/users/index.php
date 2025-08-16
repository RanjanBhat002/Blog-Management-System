<?php require_once __DIR__ . '/../includes/header.php'; require_admin(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Users</h3>
</div>
<?php $res = $mysqli->query("SELECT id,name,email,role,created_at FROM users ORDER BY created_at DESC"); ?>
<table class="table table-striped">
  <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th></th></tr></thead>
  <tbody>
  <?php while($u = $res->fetch_assoc()): ?>
    <tr>
      <td><?= e($u['name']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['role']) ?></td>
      <td><?= e($u['created_at']) ?></td>
      <td class="text-end">
        <?php if ($u['role'] !== 'admin'): ?>
          <a class="btn btn-sm btn-outline-primary" href="promote.php?id=<?= (int)$u['id'] ?>">Make Admin</a>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
