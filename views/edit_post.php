<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id=?'); $stmt->execute([$id]); $post = $stmt->fetch();
if (!$post) { http_response_code(404); die('Not found'); }
if ($post['user_id']!=current_user_id() && !is_admin()) { http_response_code(403); die('Forbidden'); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $stmt = $pdo->prepare('UPDATE posts SET title=?, content=? WHERE id=?');
    $stmt->execute([$title,$content,$id]);
    flash('success','Updated.');
    redirect('/post.php?id='.$id);
}
require __DIR__ . '/../includes/header.php';
?>
<div class="container" style="max-width:720px">
<div class="card"><div class="card-body">
<h4>Edit post</h4>
<form method="post"><?= csrf_field() ?>
<div class="mb-2"><label>Title</label><input class="form-control" name="title" value="<?= e($post['title']) ?>" required></div>
<div class="mb-2"><label>Content</label><textarea class="form-control" name="content" rows="6"><?= e($post['content']) ?></textarea></div>
<button class="btn btn-danger">Save</button>
</form>
</div></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
