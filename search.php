<?php
require_once __DIR__ . '/config/config.php';
$q = trim($_GET['q'] ?? '');
$results = ['users'=>[], 'communities'=>[], 'posts'=>[]];
if ($q !== '') {
    $like = '%'.$q.'%';
    $stmt = $pdo->prepare('SELECT id,username,profile_image FROM users WHERE username LIKE ? LIMIT 20');
    $stmt->execute([$like]); $results['users'] = $stmt->fetchAll();
    $stmt = $pdo->prepare('SELECT id,name,description FROM communities WHERE name LIKE ? OR description LIKE ? LIMIT 20');
    $stmt->execute([$like,$like]); $results['communities'] = $stmt->fetchAll();
    $stmt = $pdo->prepare('SELECT p.id,p.title,p.created_at,u.username FROM posts p JOIN users u ON u.id=p.user_id WHERE p.title LIKE ? OR p.content LIKE ? ORDER BY p.created_at DESC LIMIT 30');
    $stmt->execute([$like,$like]); $results['posts'] = $stmt->fetchAll();
}
require __DIR__ . '/includes/header.php';
?>
<div class="container">
<h4>Search results for "<?= e($q) ?>"</h4>
<ul class="nav nav-tabs" role="tablist">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#posts">Posts (<?= count($results['posts']) ?>)</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#users">Users (<?= count($results['users']) ?>)</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#comms">Communities (<?= count($results['communities']) ?>)</a></li>
</ul>
<div class="tab-content py-3">
  <div class="tab-pane fade show active" id="posts">
    <?php foreach($results['posts'] as $p): ?>
      <div class="card mb-2"><div class="card-body">
        <a href="<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>"><?= e($p['title']) ?></a>
        <div class="small text-muted">u/<?= e($p['username']) ?> · <?= time_ago($p['created_at']) ?></div>
      </div></div>
    <?php endforeach; ?>
  </div>
  <div class="tab-pane fade" id="users">
    <?php foreach($results['users'] as $u): ?>
      <div class="card mb-2"><div class="card-body">
        <a href="<?= BASE_URL ?>/profile.php?id=<?= $u['id'] ?>">u/<?= e($u['username']) ?></a>
      </div></div>
    <?php endforeach; ?>
  </div>
  <div class="tab-pane fade" id="comms">
    <?php foreach($results['communities'] as $c): ?>
      <div class="card mb-2"><div class="card-body">
        <a href="<?= BASE_URL ?>/community.php?id=<?= $c['id'] ?>">r/<?= e($c['name']) ?></a>
        <div class="small text-muted"><?= e($c['description']) ?></div>
      </div></div>
    <?php endforeach; ?>
  </div>
</div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
