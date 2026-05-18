<?php
require_once __DIR__ . '/../config/config.php';
require_login(); if (!is_admin()) { http_response_code(403); die('Admin only'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $pid = (int)$_POST['post_id'];
    $pdo->prepare('DELETE FROM posts WHERE id=?')->execute([$pid]);
    redirect('/admin/posts.php');
}
$posts = $pdo->query('SELECT p.*, u.username, c.name AS community FROM posts p JOIN users u ON u.id=p.user_id JOIN communities c ON c.id=p.community_id ORDER BY p.created_at DESC LIMIT 200')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="container"><h4>Posts</h4>
<table class="table table-hover bg-body">
<thead><tr><th>ID</th><th>Title</th><th>Community</th><th>Author</th><th>Date</th><th></th></tr></thead>
<tbody>
<?php foreach($posts as $p): ?>
<tr>
  <td><?= $p['id'] ?></td>
  <td><a href="<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>"><?= e($p['title']) ?></a></td>
  <td>r/<?= e($p['community']) ?></td>
  <td>u/<?= e($p['username']) ?></td>
  <td><?= e($p['created_at']) ?></td>
  <td><form method="post" class="d-inline" onsubmit="return confirm('Delete?')"><?= csrf_field() ?>
    <input type="hidden" name="post_id" value="<?= $p['id'] ?>">
    <button class="btn btn-sm btn-danger">Delete</button>
  </form></td>
</tr>
<?php endforeach; ?>
</tbody></table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
