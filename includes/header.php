<?php require_once __DIR__ . '/../config/config.php'; ?>
<!doctype html>
<html lang="en" data-bs-theme="<?= e($_COOKIE['theme'] ?? 'light') ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($pageTitle) ? e($pageTitle).' · ' : '' ?>Social App</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top border-bottom shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-danger" href="<?= BASE_URL ?>/index.php"><i class="bi bi-reddit"></i> SocialApp</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMain">
      <form class="d-flex mx-lg-3 flex-grow-1" action="<?= BASE_URL ?>/search.php" method="get">
        <input class="form-control" type="search" name="q" placeholder="Search posts, users, communities" value="<?= e($_GET['q'] ?? '') ?>">
      </form>
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/community.php">Communities</a></li>
        <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link position-relative" href="<?= BASE_URL ?>/views/notifications.php">
            <i class="bi bi-bell"></i>
            <?php $n = unread_notif_count(); if ($n): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $n ?></span>
            <?php endif; ?>
          </a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
              <img src="<?= BASE_URL ?>/uploads/profiles/<?= e(current_user()['profile_image']) ?>" onerror="this.src='<?= BASE_URL ?>/assets/images/default.png'" class="rounded-circle" width="28" height="28">
              <?= e(current_user()['username']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile.php">Profile</a></li>
              <li><a class="dropdown-item" href="<?= BASE_URL ?>/views/saved.php">Saved</a></li>
              <?php if (is_admin()): ?><li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/index.php">Admin Panel</a></li><?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#" onclick="toggleTheme();return false;">Toggle theme</a></li>
              <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-danger ms-2" href="<?= BASE_URL ?>/register.php">Sign up</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container-fluid py-3">
<?php if ($m = flash('success')): ?><div class="container"><div class="alert alert-success"><?= e($m) ?></div></div><?php endif; ?>
<?php if ($m = flash('error')): ?><div class="container"><div class="alert alert-danger"><?= e($m) ?></div></div><?php endif; ?>
