<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$stmt = $pdo->prepare('SELECT p.*, u.username, c.name AS community FROM saved_posts s JOIN posts p ON p.id=s.post_id JOIN users u ON u.id=p.user_id JOIN communities c ON c.id=p.community_id WHERE s.user_id=? ORDER BY s.created_at DESC');
$stmt->execute([current_user_id()]);
$posts = $stmt->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="container"><h4>Saved posts</h4>
<?php foreach($posts as $p): ?>
  <div class="card mb-2"><div class="card-body">
    <small class="text-muted">r/<?= e($p['community']) ?> · u/<?= e($p['username']) ?></small>
    <a href="<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>" class="d-block text-decoration-none text-body"><h6><?= e($p['title']) ?></h6></a>
  </div></div>
<?php endforeach; ?>
<?php if(!$posts): ?><div class="alert alert-light">Nothing saved yet.</div><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
