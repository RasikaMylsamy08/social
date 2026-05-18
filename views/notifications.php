<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$pdo->prepare('UPDATE notifications SET is_read=1 WHERE user_id=?')->execute([current_user_id()]);
$stmt = $pdo->prepare('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 100');
$stmt->execute([current_user_id()]);
$notes = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="container" style="max-width:720px">
<h4>Notifications</h4>
<?php foreach($notes as $n): ?>
  <a href="<?= BASE_URL . e($n['link']) ?>" class="list-group-item d-block text-decoration-none">
    <div><?= e($n['message']) ?></div>
    <small class="text-muted"><?= time_ago($n['created_at']) ?></small>
  </a>
<?php endforeach; ?>
<?php if(!$notes): ?><div class="alert alert-light">No notifications.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
