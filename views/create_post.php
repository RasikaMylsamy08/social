<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$communities = $pdo->query('SELECT id,name FROM communities ORDER BY name')->fetchAll();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $type = $_POST['type'] ?? 'text';
    $content = trim($_POST['content'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $community_id = (int)($_POST['community_id'] ?? 0);
    $img = null;
    if ($title==='' || !$community_id) $error='Title and community required.';
    elseif ($type==='link' && !filter_var($link, FILTER_VALIDATE_URL)) $error='Invalid URL.';
    else {
        if ($type==='image' && !empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if (in_array($ext,['jpg','jpeg','png','gif','webp']) && $_FILES['image']['size']<5*1024*1024) {
                $img = 'p_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
                move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_POSTS.$img);
            }
        }
        $stmt = $pdo->prepare('INSERT INTO posts (user_id,community_id,title,type,content,image,link) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([current_user_id(),$community_id,$title,$type,$content ?: null,$img,$type==='link'?$link:null]);
        $id = $pdo->lastInsertId();
        flash('success','Post created.');
        redirect('/post.php?id='.$id);
    }
}
require __DIR__ . '/../includes/header.php';
?>
<div class="container" style="max-width:720px">
<div class="card"><div class="card-body">
  <h4>Create a post</h4>
  <?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-2"><label class="form-label">Community</label>
      <select name="community_id" class="form-select" required>
        <option value="">Choose...</option>
        <?php foreach($communities as $c): ?><option value="<?= $c['id'] ?>">r/<?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <ul class="nav nav-tabs mb-2">
      <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#text" onclick="document.getElementById('type').value='text'">Text</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#image" onclick="document.getElementById('type').value='image'">Image</a></li>
      <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#link" onclick="document.getElementById('type').value='link'">Link</a></li>
    </ul>
    <input type="hidden" name="type" id="type" value="text">
    <div class="mb-2"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="255" required></div>
    <div class="tab-content">
      <div class="tab-pane fade show active" id="text"><textarea class="form-control" name="content" rows="5" placeholder="Text (optional)"></textarea></div>
      <div class="tab-pane fade" id="image"><input type="file" class="form-control" name="image" accept="image/*"></div>
      <div class="tab-pane fade" id="link"><input type="url" class="form-control" name="link" placeholder="https://"></div>
    </div>
    <button class="btn btn-danger mt-3">Post</button>
  </form>
</div></div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
