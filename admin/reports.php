<?php
require_once __DIR__ . '/../config/config.php';
require_login(); if (!is_admin()) { http_response_code(403); die('Admin only'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $rid = (int)$_POST['report_id'];
    $action = $_POST['action'];
    if ($action==='resolve') $pdo->prepare('UPDATE reports SET status="resolved" WHERE id=?')->execute([$rid]);
    if ($action==='delete_post') {
        $r = $pdo->prepare('SELECT post_id FROM reports WHERE id=?'); $r->execute([$rid]); $row=$r->fetch();
        if ($row && $row['post_id']) $pdo->prepare('DELETE FROM posts WHERE id=?')->execute([$row['post_id']]);
        $pdo->prepare('UPDATE reports SET status="resolved" WHERE id=?')->execute([$rid]);
    }
    redirect('/admin/reports.php');
}
$reports = $pdo->query('SELECT r.*, u.username AS reporter, p.title FROM reports r JOIN users u ON u.id=r.reporter_id LEFT JOIN posts p ON p.id=r.post_id ORDER BY r.created_at DESC')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="container"><h4>Reports</h4>
<table class="table bg-body">
<thead><tr><th>ID</th><th>Reporter</th><th>Post</th><th>Reason</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php foreach($reports as $r): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td>u/<?= e($r['reporter']) ?></td>
  <td><?php if($r['post_id']): ?><a href="<?= BASE_URL ?>/post.php?id=<?= $r['post_id'] ?>"><?= e($r['title'] ?? '#'.$r['post_id']) ?></a><?php endif; ?></td>
  <td><?= e($r['reason']) ?></td>
  <td><?= e($r['status']) ?></td>
  <td>
    <form method="post" class="d-inline"><?= csrf_field() ?>
      <input type="hidden" name="report_id" value="<?= $r['id'] ?>">
      <button name="action" value="resolve" class="btn btn-sm btn-success">Resolve</button>
      <button name="action" value="delete_post" class="btn btn-sm btn-danger">Delete Post</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table>
<?php if(!$reports): ?><div class="alert alert-light">No reports.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
