<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if (!preg_match('/^[a-zA-Z0-9_]{3,80}$/',$name)) $error='Name must be 3-80 chars (letters, numbers, underscore).';
    else {
        $stmt = $pdo->prepare('SELECT id FROM communities WHERE name=?'); $stmt->execute([$name]);
        if ($stmt->fetch()) $error='Community already exists.';
        else {
            $pdo->prepare('INSERT INTO communities (name,description,created_by) VALUES (?,?,?)')
                ->execute([$name,$desc,current_user_id()]);
            $cid = $pdo->lastInsertId();
            $pdo->prepare('INSERT INTO community_members (community_id,user_id,is_moderator) VALUES (?,?,1)')
                ->execute([$cid, current_user_id()]);
            flash('success','Community created.');
            redirect('/community.php?id='.$cid);
        }
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="container" style="max-width:520px">
<div class="card"><div class="card-body">
<h4>Create community</h4>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
  <div class="mb-2"><label>Name</label><input class="form-control" name="name" required></div>
  <div class="mb-2"><label>Description</label><textarea class="form-control" name="description" rows="3"></textarea></div>
  <button class="btn btn-danger">Create</button>
</form>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
