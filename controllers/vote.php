<?php
require_once __DIR__ . '/../config/config.php';
header('Content-Type: application/json');
if (!is_logged_in()) { echo json_encode(['error'=>'Login required']); exit; }
if ($_SERVER['REQUEST_METHOD']!=='POST') { echo json_encode(['error'=>'POST only']); exit; }
if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
    echo json_encode(['error'=>'Invalid CSRF']); exit;
}
$post_id = (int)($_POST['post_id'] ?? 0);
$type = $_POST['vote'] ?? '';
$vt = $type==='up' ? 1 : ($type==='down' ? -1 : 0);
if (!$post_id || !$vt) { echo json_encode(['error'=>'Invalid input']); exit; }

$ps = $pdo->prepare('SELECT user_id FROM posts WHERE id=?');
$ps->execute([$post_id]);
$post = $ps->fetch();
if (!$post) { echo json_encode(['error'=>'Post not found']); exit; }

$stmt = $pdo->prepare('SELECT id, vote_type FROM votes WHERE user_id=? AND post_id=?');
$stmt->execute([current_user_id(), $post_id]);
$existing = $stmt->fetch();
if ($existing) {
    if ($existing['vote_type']==$vt) {
        $pdo->prepare('DELETE FROM votes WHERE id=?')->execute([$existing['id']]);
        $vt = 0;
    } else {
        $pdo->prepare('UPDATE votes SET vote_type=? WHERE id=?')->execute([$vt, $existing['id']]);
    }
} else {
    $pdo->prepare('INSERT INTO votes (user_id,post_id,vote_type) VALUES (?,?,?)')->execute([current_user_id(),$post_id,$vt]);
    notify($post['user_id'], current_user_id(), 'vote', current_user()['username'].' voted on your post', '/post.php?id='.$post_id);
}
$score = post_score($post_id);
echo json_encode(['score'=>$score, 'user_vote'=>$vt]);
