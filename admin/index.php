<?php
require_once __DIR__ . '/../config/config.php';
require_login();
if (!is_admin()) { http_response_code(403); die('Admin only'); }
$stats = [
  'users' => $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
  'posts' => $pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
  'comments' => $pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn(),
  'communities' => $pdo->query('SELECT COUNT(*) FROM communities')->fetchColumn(),
  'reports' => $pdo->query('SELECT COUNT(*) FROM reports WHERE status="pending"')->fetchColumn(),
];
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
<h4>Admin Dashboard</h4>
<div class="row g-3">
<?php foreach($stats as $k=>$v): ?>
  <div class="col-md-2"><div class="card text-center"><div class="card-body">
    <h3><?= $v ?></h3><div class="text-muted text-capitalize"><?= $k ?></div>
  </div></div></div>
<?php endforeach; ?>
</div>
<div class="mt-4"><div class="list-group">
  <a class="list-group-item list-group-item-action" href="users.php">Manage Users</a>
  <a class="list-group-item list-group-item-action" href="posts.php">Manage Posts</a>
  <a class="list-group-item list-group-item-action" href="reports.php">Moderate Reports</a>
</div></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
