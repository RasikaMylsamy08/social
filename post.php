<?php
require_once __DIR__ . '/config/config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT p.*, u.username, c.name AS community FROM posts p JOIN users u ON u.id=p.user_id JOIN communities c ON c.id=p.community_id WHERE p.id=?');
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post) { http_response_code(404); die('Post not found'); }

// Save / unsave / delete / add comment
if ($_SERVER['REQUEST_METHOD']==='POST') {
    require_login(); verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action==='comment') {
        $content = trim($_POST['content'] ?? '');
        $parent = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        if ($content !== '') {
            $stmt = $pdo->prepare('INSERT INTO comments (post_id,user_id,parent_id,content) VALUES (?,?,?,?)');
            $stmt->execute([$id, current_user_id(), $parent, $content]);
            // Notify post owner / parent comment author
            notify($post['user_id'], current_user_id(), 'comment', current_user()['username'].' commented on your post', '/post.php?id='.$id);
            if ($parent) {
                $ps = $pdo->prepare('SELECT user_id FROM comments WHERE id=?'); $ps->execute([$parent]);
                if ($r = $ps->fetch()) notify($r['user_id'], current_user_id(), 'reply', current_user()['username'].' replied to your comment', '/post.php?id='.$id);
            }
        }
    } elseif ($action==='save') {
        $stmt = $pdo->prepare('INSERT IGNORE INTO saved_posts (user_id,post_id) VALUES (?,?)');
        $stmt->execute([current_user_id(), $id]);
    } elseif ($action==='unsave') {
        $stmt = $pdo->prepare('DELETE FROM saved_posts WHERE user_id=? AND post_id=?');
        $stmt->execute([current_user_id(), $id]);
    } elseif ($action==='delete' && (current_user_id()==$post['user_id'] || is_admin())) {
        $stmt = $pdo->prepare('DELETE FROM posts WHERE id=?'); $stmt->execute([$id]);
        flash('success','Post deleted.'); redirect('/index.php');
    } elseif ($action==='report') {
        $stmt = $pdo->prepare('INSERT INTO reports (reporter_id,post_id,reason) VALUES (?,?,?)');
        $stmt->execute([current_user_id(),$id,trim($_POST['reason'] ?? 'No reason')]);
        flash('success','Report submitted.');
    }
    redirect('/post.php?id='.$id);
}

$score = post_score($id);
$uv = user_vote_for_post($id);
$saved = false;
if (is_logged_in()) {
    $s = $pdo->prepare('SELECT 1 FROM saved_posts WHERE user_id=? AND post_id=?');
    $s->execute([current_user_id(), $id]);
    $saved = (bool)$s->fetch();
}

$cstmt = $pdo->prepare('SELECT c.*, u.username FROM comments c JOIN users u ON u.id=c.user_id WHERE c.post_id=? ORDER BY c.created_at ASC');
$cstmt->execute([$id]);
$allComments = $cstmt->fetchAll();
$byParent = [];
foreach ($allComments as $c) { $byParent[$c['parent_id'] ?? 0][] = $c; }

function render_comments($parent, &$byParent, $depth=0) {
    if (empty($byParent[$parent])) return;
    foreach ($byParent[$parent] as $c) { ?>
      <div class="comment">
        <div class="small text-muted">u/<?= e($c['username']) ?> · <?= time_ago($c['created_at']) ?></div>
        <div><?= nl2br(e($c['content'])) ?></div>
        <?php if (is_logged_in()): ?>
        <a href="#" class="small" onclick="document.getElementById('reply-<?= $c['id'] ?>').classList.toggle('d-none');return false;">Reply</a>
        <form method="post" id="reply-<?= $c['id'] ?>" class="d-none mt-2">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="comment">
          <input type="hidden" name="parent_id" value="<?= $c['id'] ?>">
          <textarea name="content" class="form-control form-control-sm" rows="2" required></textarea>
          <button class="btn btn-sm btn-danger mt-1">Reply</button>
        </form>
        <?php endif; ?>
        <?php render_comments($c['id'], $byParent, $depth+1); ?>
      </div>
<?php }
}

require __DIR__ . '/includes/header.php';
?>
<div class="container"><div class="row"><div class="col-lg-8">
  <div class="card mb-3"><div class="card-body d-flex">
    <div class="text-center me-3">
      <button class="vote-btn <?= $uv==1?'active up':'' ?>" data-post="<?= $post['id'] ?>" data-type="up"><i class="bi bi-arrow-up-circle fs-4"></i></button>
      <div id="score-<?= $post['id'] ?>" class="fw-bold"><?= $score ?></div>
      <button class="vote-btn <?= $uv==-1?'active down':'' ?>" data-post="<?= $post['id'] ?>" data-type="down"><i class="bi bi-arrow-down-circle fs-4"></i></button>
    </div>
    <div class="flex-grow-1">
      <div class="small text-muted">
        <a href="<?= BASE_URL ?>/community.php?id=<?= $post['community_id'] ?>">r/<?= e($post['community']) ?></a> ·
        u/<?= e($post['username']) ?> · <?= time_ago($post['created_at']) ?>
      </div>
      <h4><?= e($post['title']) ?></h4>
      <?php if ($post['type']==='image' && $post['image']): ?>
        <img src="<?= BASE_URL ?>/uploads/posts/<?= e($post['image']) ?>" class="img-fluid rounded">
      <?php elseif ($post['type']==='link' && $post['link']): ?>
        <a href="<?= e($post['link']) ?>" target="_blank" rel="noopener"><?= e($post['link']) ?></a>
      <?php else: ?>
        <p><?= nl2br(e($post['content'])) ?></p>
      <?php endif; ?>
      <?php if (is_logged_in()): ?>
      <div class="mt-3 d-flex gap-2">
        <form method="post" class="d-inline"><?= csrf_field() ?>
          <input type="hidden" name="action" value="<?= $saved?'unsave':'save' ?>">
          <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-bookmark<?= $saved?'-fill':'' ?>"></i> <?= $saved?'Unsave':'Save' ?></button>
        </form>
        <?php if (current_user_id()==$post['user_id'] || is_admin()): ?>
          <a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>/views/edit_post.php?id=<?= $post['id'] ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Delete this post?')"><?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <button class="btn btn-sm btn-outline-danger">Delete</button>
          </form>
        <?php endif; ?>
        <form method="post" class="d-inline"><?= csrf_field() ?>
          <input type="hidden" name="action" value="report">
          <input type="hidden" name="reason" value="Inappropriate">
          <button class="btn btn-sm btn-outline-warning">Report</button>
        </form>
      </div>
      <?php endif; ?>
    </div>
  </div></div>

  <div class="card"><div class="card-body">
    <h5>Comments</h5>
    <?php if (is_logged_in()): ?>
    <form method="post" class="mb-3">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="comment">
      <textarea name="content" class="form-control" rows="3" required placeholder="Add a comment"></textarea>
      <button class="btn btn-danger mt-2">Comment</button>
    </form>
    <?php else: ?><div class="alert alert-light"><a href="<?= BASE_URL ?>/login.php">Log in</a> to comment.</div><?php endif; ?>
    <?php render_comments(0, $byParent); ?>
  </div></div>
</div>
<div class="col-lg-4"><?php require __DIR__ . '/includes/sidebar.php'; ?></div>
</div></div>
<meta name="csrf" content="<?= csrf_token() ?>">
<script>window.BASE_URL='<?= BASE_URL ?>';</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
