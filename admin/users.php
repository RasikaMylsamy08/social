<?php
require_once __DIR__ . '/../config/config.php';
require_login(); if (!is_admin()) { http_response_code(403); die('Admin only'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $uid = (int)$_POST['user_id'];
    $action = $_POST['action'];
    if ($action==='ban')   $pdo->prepare('UPDATE users SET is_banned=1 WHERE id=?')->execute([$uid]);
    if ($action==='unban') $pdo->prepare('UPDATE users SET is_banned=0 WHERE id=?')->execute([$uid]);
    if ($action==='delete' && $uid != current_user_id()) $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$uid]);
    redirect('/admin/users.php');
}
$users = $pdo->query('SELECT * FROM users ORDER BY created_at DESC')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="container"><h4>Users</h4>
<table class="table table-hover bg-body">
<thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
<?php foreach($users as $u): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><a href="<?= BASE_URL ?>/profile.php?id=<?= $u['id'] ?>">u/<?= e($u['username']) ?></a></td>
  <td><?= e($u['email']) ?></td>
  <td><?= $u['is_banned']?'<span class="badge bg-danger">Banned</span>':'<span class="badge bg-success">Active</span>' ?></td>
  <td>
    <form method="post" class="d-inline"><?= csrf_field() ?>
      <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
      <?php if($u['is_banned']): ?>
        <button name="action" value="unban" class="btn btn-sm btn-success">Unban</button>
      <?php else: ?>
        <button name="action" value="ban" class="btn btn-sm btn-warning">Ban</button>
      <?php endif; ?>
      <button name="action" value="delete" class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">Delete</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
