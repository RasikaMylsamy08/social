<?php
require_once __DIR__ . '/config/config.php';
$id = (int)($_GET['id'] ?? 0);

// List view
if (!$id) {
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        // Search/filter not implemented separately; just list
    }
    $list = $pdo->query('SELECT c.*, COUNT(cm.id) AS members, u.username AS creator FROM communities c LEFT JOIN community_members cm ON cm.community_id=c.id LEFT JOIN users u ON u.id=c.created_by GROUP BY c.id ORDER BY members DESC')->fetchAll();
    require __DIR__ . '/includes/header.php'; ?>
    <div class="container"><h4 class="mb-3">All Communities</h4>
    <div class="row g-3">
    <?php foreach ($list as $c): ?>
      <div class="col-md-4"><div class="card h-100"><div class="community-banner"></div>
        <div class="card-body">
          <h5><a href="?id=<?= $c['id'] ?>">r/<?= e($c['name']) ?></a></h5>
          <p class="small text-muted"><?= e($c['description']) ?></p>
          <div class="small">Members: <?= $c['members'] ?> · By u/<?= e($c['creator']) ?></div>
        </div></div></div>
    <?php endforeach; ?>
    </div></div>
    <?php require __DIR__ . '/includes/footer.php'; exit;
}

$stmt = $pdo->prepare('SELECT c.*, u.username AS creator FROM communities c JOIN users u ON u.id=c.created_by WHERE c.id=?');
$stmt->execute([$id]);
$comm = $stmt->fetch();
if (!$comm) { http_response_code(404); die('Community not found'); }

// Join/leave
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_login(); verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action==='join') {
        $stmt = $pdo->prepare('INSERT IGNORE INTO community_members (community_id,user_id) VALUES (?,?)');
        $stmt->execute([$id, current_user_id()]);
    } elseif ($action==='leave') {
        $stmt = $pdo->prepare('DELETE FROM community_members WHERE community_id=? AND user_id=?');
        $stmt->execute([$id, current_user_id()]);
    }
    redirect('/community.php?id='.$id);
}

$isMember = false; $isMod = false;
if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT is_moderator FROM community_members WHERE community_id=? AND user_id=?');
    $stmt->execute([$id, current_user_id()]);
    $row = $stmt->fetch();
    $isMember = (bool)$row;
    $isMod = $row && $row['is_moderator'];
}

$pstmt = $pdo->prepare('SELECT p.*, u.username,
  (SELECT COALESCE(SUM(vote_type),0) FROM votes v WHERE v.post_id=p.id) AS score
  FROM posts p JOIN users u ON u.id=p.user_id WHERE p.community_id=? ORDER BY p.created_at DESC');
$pstmt->execute([$id]);
$posts = $pstmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="card mb-3"><div class="community-banner"></div>
    <div class="card-body d-flex justify-content-between align-items-center">
      <div>
        <h4 class="mb-0">r/<?= e($comm['name']) ?></h4>
        <p class="text-muted mb-0"><?= e($comm['description']) ?></p>
        <small>Created by u/<?= e($comm['creator']) ?></small>
      </div>
      <?php if (is_logged_in()): ?>
      <form method="post" class="m-0">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $isMember?'leave':'join' ?>">
        <button class="btn <?= $isMember?'btn-outline-danger':'btn-danger' ?>"><?= $isMember?'Leave':'Join' ?></button>
      </form>
      <?php endif; ?>
    </div>
  </div>
  <div class="row">
    <div class="col-lg-8">
      <?php foreach ($posts as $p): $uv = user_vote_for_post($p['id']); ?>
        <div class="card mb-2"><div class="card-body d-flex">
          <div class="text-center me-3">
            <button class="vote-btn <?= $uv==1?'active up':'' ?>" data-post="<?= $p['id'] ?>" data-type="up"><i class="bi bi-arrow-up-circle"></i></button>
            <div id="score-<?= $p['id'] ?>"><?= $p['score'] ?></div>
            <button class="vote-btn <?= $uv==-1?'active down':'' ?>" data-post="<?= $p['id'] ?>" data-type="down"><i class="bi bi-arrow-down-circle"></i></button>
          </div>
          <div>
            <a href="<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>" class="text-decoration-none text-body"><h6 class="mb-0"><?= e($p['title']) ?></h6></a>
            <small class="text-muted">u/<?= e($p['username']) ?> · <?= time_ago($p['created_at']) ?></small>
          </div>
        </div></div>
      <?php endforeach; ?>
      <?php if(!$posts): ?><div class="alert alert-light">No posts in this community yet.</div><?php endif; ?>
    </div>
    <div class="col-lg-4"><?php require __DIR__ . '/includes/sidebar.php'; ?></div>
  </div>
</div>
<meta name="csrf" content="<?= csrf_token() ?>">
<script>window.BASE_URL='<?= BASE_URL ?>';</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
