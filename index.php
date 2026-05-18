<?php require_once __DIR__ . '/config/config.php'; require __DIR__ . '/includes/header.php'; ?>
<div class="container">
<div class="row">
  <div class="col-lg-8">
    <h4 class="mb-3">
      <?php $sort = $_GET['sort'] ?? 'new'; ?>
      <a href="?sort=new" class="btn btn-sm <?= $sort==='new'?'btn-danger':'btn-outline-secondary' ?>">New</a>
      <a href="?sort=trending" class="btn btn-sm <?= $sort==='trending'?'btn-danger':'btn-outline-secondary' ?>">Trending</a>
    </h4>
    <?php
    if ($sort === 'trending') {
      $sql = 'SELECT p.*, u.username, c.name AS community,
              (SELECT COALESCE(SUM(vote_type),0) FROM votes v WHERE v.post_id=p.id) AS score
              FROM posts p JOIN users u ON u.id=p.user_id JOIN communities c ON c.id=p.community_id
              WHERE p.created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
              ORDER BY score DESC, p.created_at DESC LIMIT 30';
    } else {
      $sql = 'SELECT p.*, u.username, c.name AS community,
              (SELECT COALESCE(SUM(vote_type),0) FROM votes v WHERE v.post_id=p.id) AS score
              FROM posts p JOIN users u ON u.id=p.user_id JOIN communities c ON c.id=p.community_id
              ORDER BY p.created_at DESC LIMIT 30';
    }
    $posts = $pdo->query($sql)->fetchAll();
    if (!$posts): ?>
      <div class="alert alert-info">No posts yet. Be the first!</div>
    <?php endif;
    foreach ($posts as $p):
      $uv = user_vote_for_post($p['id']);
    ?>
      <div class="card post-card mb-3">
        <div class="card-body d-flex">
          <div class="text-center me-3">
            <button class="vote-btn <?= $uv==1?'active up':'' ?>" data-post="<?= $p['id'] ?>" data-type="up"><i class="bi bi-arrow-up-circle fs-4"></i></button>
            <div id="score-<?= $p['id'] ?>" class="fw-bold"><?= $p['score'] ?></div>
            <button class="vote-btn <?= $uv==-1?'active down':'' ?>" data-post="<?= $p['id'] ?>" data-type="down"><i class="bi bi-arrow-down-circle fs-4"></i></button>
          </div>
          <div class="flex-grow-1">
            <div class="small text-muted">
              <a href="<?= BASE_URL ?>/community.php?id=<?= $p['community_id'] ?>">r/<?= e($p['community']) ?></a>
              · Posted by <a href="<?= BASE_URL ?>/profile.php?id=<?= $p['user_id'] ?>">u/<?= e($p['username']) ?></a>
              · <?= time_ago($p['created_at']) ?>
            </div>
            <h5 class="mt-1"><a href="<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>" class="text-decoration-none text-body"><?= e($p['title']) ?></a></h5>
            <?php if ($p['type']==='image' && $p['image']): ?>
              <img src="<?= BASE_URL ?>/uploads/posts/<?= e($p['image']) ?>" class="img-fluid rounded mt-2" style="max-height:400px">
            <?php elseif ($p['type']==='link' && $p['link']): ?>
              <a href="<?= e($p['link']) ?>" target="_blank" rel="noopener"><?= e($p['link']) ?></a>
            <?php else: ?>
              <p class="mb-0 text-muted"><?= e(mb_substr($p['content'] ?? '', 0, 240)) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="col-lg-4">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
  </div>
</div>
</div>
<meta name="csrf" content="<?= csrf_token() ?>">
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
