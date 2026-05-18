<?php
// Helper functions used across the app

function e($str) {
    // Escape output to prevent XSS
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit;
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) redirect('/login.php');
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function current_user() {
    global $pdo;
    if (!is_logged_in()) return null;
    static $u = null;
    if ($u === null) {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id=?');
        $stmt->execute([current_user_id()]);
        $u = $stmt->fetch();
    }
    return $u;
}

function is_admin() {
    global $pdo;
    if (!is_logged_in()) return false;
    $stmt = $pdo->prepare('SELECT id FROM admins WHERE user_id=?');
    $stmt->execute([current_user_id()]);
    return (bool)$stmt->fetch();
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function verify_csrf() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(419);
        die('Invalid CSRF token.');
    }
}

function flash($key, $msg = null) {
    if ($msg === null) {
        $v = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $v;
    }
    $_SESSION['flash'][$key] = $msg;
}

function post_score($post_id) {
    global $pdo;
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(vote_type),0) FROM votes WHERE post_id=?');
    $stmt->execute([$post_id]);
    return (int)$stmt->fetchColumn();
}

function user_vote_for_post($post_id) {
    global $pdo;
    if (!is_logged_in()) return 0;
    $stmt = $pdo->prepare('SELECT vote_type FROM votes WHERE post_id=? AND user_id=?');
    $stmt->execute([$post_id, current_user_id()]);
    return (int)($stmt->fetchColumn() ?: 0);
}

function notify($user_id, $from_user_id, $type, $message, $link) {
    global $pdo;
    if ($user_id == $from_user_id) return;
    $stmt = $pdo->prepare('INSERT INTO notifications (user_id, from_user_id, type, message, link) VALUES (?,?,?,?,?)');
    $stmt->execute([$user_id, $from_user_id, $type, $message, $link]);
}

function unread_notif_count() {
    global $pdo;
    if (!is_logged_in()) return 0;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0');
    $stmt->execute([current_user_id()]);
    return (int)$stmt->fetchColumn();
}

function time_ago($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return $diff . 's ago';
    if ($diff < 3600) return floor($diff/60) . 'm ago';
    if ($diff < 86400) return floor($diff/3600) . 'h ago';
    return floor($diff/86400) . 'd ago';
}
