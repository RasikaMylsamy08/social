<?php
require_once __DIR__ . '/config/config.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $u = trim($_POST['username'] ?? '');
    $em = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';
    if (strlen($u)<3 || strlen($u)>50) $error='Username must be 3-50 chars.';
    elseif (!filter_var($em, FILTER_VALIDATE_EMAIL)) $error='Invalid email.';
    elseif (strlen($pw)<6) $error='Password must be at least 6 chars.';
    else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username=? OR email=?');
        $stmt->execute([$u,$em]);
        if ($stmt->fetch()) $error='Username or email already registered.';
        else {
            $hash = password_hash($pw, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (username,email,password) VALUES (?,?,?)');
            $stmt->execute([$u,$em,$hash]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            flash('success','Account created! Welcome.');
            redirect('/index.php');
        }
    }
}
require __DIR__ . '/includes/header.php';
?>
<div class="container" style="max-width:460px">
  <div class="card shadow-sm mt-4"><div class="card-body">
    <h4 class="mb-3">Sign up</h4>
    <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required value="<?= e($_POST['username'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required minlength="6"></div>
      <button class="btn btn-danger w-100">Create Account</button>
    </form>
    <div class="text-center mt-3 small">Already have an account? <a href="<?= BASE_URL ?>/login.php">Log in</a></div>
  </div></div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
