<?php
require_once __DIR__ . '/../config/config.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $em = trim($_POST['email'] ?? '');
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
    $stmt->execute([$em]);
    if ($u = $stmt->fetch()) {
        $token = bin2hex(random_bytes(16));
        $pdo->prepare('UPDATE users SET reset_token=? WHERE id=?')->execute([$token, $u['id']]);
        $msg = 'Reset link (demo): ' . BASE_URL . '/views/reset_password.php?token=' . $token;
    } else {
        $msg = 'If that email exists, a reset link was generated.';
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="container" style="max-width:460px">
<div class="card"><div class="card-body">
<h4>Forgot password</h4>
<?php if($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
  <div class="mb-2"><label>Email</label><input type="email" class="form-control" name="email" required></div>
  <button class="btn btn-danger">Send reset link</button>
</form>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
