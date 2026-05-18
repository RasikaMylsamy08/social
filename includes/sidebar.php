<?php
// Sidebar - top communities
$cstmt = $pdo->query('SELECT c.*, COUNT(cm.id) AS members FROM communities c LEFT JOIN community_members cm ON cm.community_id=c.id GROUP BY c.id ORDER BY members DESC LIMIT 10');
$topCommunities = $cstmt->fetchAll();
?>
<aside class="card mb-3">
  <div class="card-header fw-bold">Top Communities</div>
  <ul class="list-group list-group-flush">
    <?php foreach ($topCommunities as $c): ?>
      <li class="list-group-item d-flex justify-content-between">
        <a href="<?= BASE_URL ?>/community.php?id=<?= $c['id'] ?>">r/<?= e($c['name']) ?></a>
        <span class="badge bg-secondary"><?= $c['members'] ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
  <div class="card-footer"><a href="<?= BASE_URL ?>/community.php" class="btn btn-sm btn-outline-secondary w-100">View all</a></div>
</aside>
<?php if (is_logged_in()): ?>
<aside class="card mb-3">
  <div class="card-body">
    <a href="<?= BASE_URL ?>/views/create_post.php" class="btn btn-danger w-100 mb-2">Create Post</a>
    <a href="<?= BASE_URL ?>/views/create_community.php" class="btn btn-outline-danger w-100">New Community</a>
  </div>
</aside>
<?php endif; ?>
