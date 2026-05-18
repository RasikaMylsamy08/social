<?php
// Global configuration & secure session bootstrap
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    session_start();
}

define('BASE_URL', '/social_app');
define('UPLOAD_PROFILES', __DIR__ . '/../uploads/profiles/');
define('UPLOAD_POSTS', __DIR__ . '/../uploads/posts/');

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../includes/helpers.php';
