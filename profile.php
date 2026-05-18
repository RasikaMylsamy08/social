<?php
require_once __DIR__ . '/config/config.php';
$id = (int)($_GET['id'] ?? current_user_id());
if (!$id) redirect('/login.php');

$stmt = $pdo->prepare('SELECT * FROM users WHERE id=?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) { http_response_code(404); die('User not found'); }

// Handle profile update / image upload (only own profile)
if ($_SERVER['REQUEST_METHOD']==='POST' && $id===current_user_id()) {
    verify_csrf();
    $bio = trim($_POST['bio'] ?? '');
    $imgName = $user['profile_image'];
    if (!empty($_FILES['avatar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array($ext,$allowed) && $_FILES['avatar']['size'] < 3*1024*1024) {
            $imgName = 'u'.$id.'_'.time().'.'.$ext;
            move_uploaded_file($_FILES['avatar']['tmp_name'], UPLOAD_PROFILES.$imgName);
        }
    }
    $stmt = $pdo->prepare('UPDATE users SET bio=?, profile_image=? WHERE id=?');
    $stmt->execute([$bio,$imgName,$id]);
    flash('success','Profile updated.');
    redirect('/profile.php');
}

$posts = $pdo->prepare('SELECT p.*, c.name AS community FROM posts p JOIN communities c ON c.id=p.community_id WHERE p.user_id=? ORDER BY p.created_at DESC LIMIT 30');
$posts->execute([$id]);
$posts = $posts->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<div class="container">
<div class="row">
  <div class="col-lg-4">
    <div class="card mb-3"><div class="card-body text-center">
      <img class="rounded-circle profile-avatar mb-2" src="<?= BASE_URL ?>/uploads/profiles/<?= e($user['profile_image']) ?>" onerror="this.src='<?= BASE_URL ?>/assets/images/default.png'">
      <h5>u/<?= e($user['username']) ?></h5>
      <p class="text-muted small"><?= e($user['bio']) ?></p>
      <div class="small text-muted">Joined <?= date('M Y', strtotime($user['created_at'])) ?></div>
    </div></div>
    <?php if ($id === current_user_id()): ?>
    <div class="card"><div class="card-body">
      <h6>Edit profile</h6>
      <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="mb-2"><label class="form-label">Avatar</label><input type="file" name="avatar" class="form-control" accept="image/*"></div>
        <div class="mb-2"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="3"><?= e($user['bio']) ?></textarea></div>
        <button class="btn btn-danger w-100">Save</button>
      </form>
    </div></div>
    <?php endif; ?>
  </div>
  <div class="col-lg-8">
    <h5>Posts by u/<?= e($user['username']) ?></h5>
    <?php foreach ($posts as $p): ?>
      <div class="card mb-2"><div class="card-body">
        <div class="small text-muted">r/<?= e($p['community']) ?> · <?= time_ago($p['created_at']) ?></div>
        <a href="<?= BASE_URL ?>/post.php?id=<?= $p['id'] ?>" class="text-decoration-none text-body"><h6 class="mb-0"><?= e($p['title']) ?></h6></a>
      </div></div>
    <?php endforeach; ?>
    <?php if(!$posts): ?><div class="alert alert-light">No posts yet.</div><?php endif; ?>
  </div>
</div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
