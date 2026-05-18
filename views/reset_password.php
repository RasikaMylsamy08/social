<?php
require_once __DIR__ . '/../config/config.php';
$token = $_GET['token'] ?? ($_POST['token'] ?? '');
$msg=''; $err='';
$stmt = $pdo->prepare('SELECT id FROM users WHERE reset_token=? AND reset_token IS NOT NULL');
$stmt->execute([$token]);
$u = $stmt->fetch();
if (!$u) { $err = 'Invalid or expired token.'; }
elseif ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $pw = $_POST['password'] ?? '';
    if (strlen($pw)<6) $err='Password too short.';
    else {
        $hash = password_hash($pw, PASSWORD_BCRYPT);
        $pdo->prepare('UPDATE users SET password=?, reset_token=NULL WHERE id=?')->execute([$hash,$u['id']]);
        flash('success','Password reset. Please log in.');
        redirect('/login.php');
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="container" style="max-width:460px"><div class="card"><div class="card-body">
<h4>Reset password</h4>
<?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<?php if(!$err): ?>
<form method="post"><?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <div class="mb-2"><label>New password</label><input type="password" name="password" class="form-control" minlength="6" required></div>
  <button class="btn btn-danger">Reset</button>
</form>
<?php endif; ?>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
