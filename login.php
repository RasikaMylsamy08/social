<?php
require_once __DIR__ . '/config/config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $id = $_POST['identifier'] ?? '';
    $pw = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username=? OR email=? LIMIT 1');
    $stmt->execute([$id,$id]);
    $user = $stmt->fetch();
    if ($user && password_verify($pw, $user['password'])) {
        if ($user['is_banned']) { $error='Your account has been banned.'; }
        else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            flash('success','Welcome back, '.$user['username'].'!');
            redirect('/index.php');
        }
    } else { $error='Invalid credentials.'; }
}
require __DIR__ . '/includes/header.php';
?>
<div class="container" style="max-width:420px">
  <div class="card shadow-sm mt-4"><div class="card-body">
    <h4 class="mb-3">Log in</h4>
    <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Username or Email</label><input class="form-control" name="identifier" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
      <button class="btn btn-danger w-100">Log in</button>
    </form>
    <div class="mt-3 text-center small">
      <a href="<?= BASE_URL ?>/views/forgot_password.php">Forgot password?</a> ·
      <a href="<?= BASE_URL ?>/register.php">Create account</a>
    </div>
  </div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
