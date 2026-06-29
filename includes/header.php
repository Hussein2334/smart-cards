<?php
// includes/header.php
$user = isLoggedIn() ? currentUser() : null;
$notif_count = $user ? unreadNotifs($user['id']) : 0;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $page_title ?? SITE_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<!-- Fonti za Playfair Display na Dancing Script -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Dancing+Script:wght@500;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">

<style>
  /* Muonekano wa navbar na footer – unalingana na login */
  body {
    background: #f3f4f6;
    font-family: 'Inter', sans-serif;
  }

  #mainNav {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    padding: 0.8rem 0;
  }

  #mainNav .navbar-brand {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 1.6rem;
    color: #fff !important;
    letter-spacing: 0.5px;
  }
  #mainNav .navbar-brand .brand-icon {
    font-size: 1.8rem;
    margin-right: 0.3rem;
  }

  #mainNav .nav-link {
    color: rgba(255,255,255,0.85) !important;
    font-weight: 500;
    padding: 0.6rem 1rem;
    border-radius: 50px;
    transition: all 0.3s ease;
  }
  #mainNav .nav-link:hover {
    color: #fff !important;
    background: rgba(255,255,255,0.12);
  }
  #mainNav .nav-link i {
    margin-right: 4px;
  }

  .btn-accent {
    background: linear-gradient(135deg, #1e3a8a, #7c3aed);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    padding: 0.5rem 1.8rem;
    box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3);
    transition: all 0.3s ease;
    text-decoration: none;
  }
  .btn-accent:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(124, 58, 237, 0.5);
    color: #fff;
    background: linear-gradient(135deg, #1e40af, #8b5cf6);
  }

  .avatar-sm {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #fff;
    font-size: 1rem;
  }

  .badge.bg-danger {
    background: #ef4444 !important;
    font-size: 0.65rem;
    padding: 0.25rem 0.5rem;
  }

  /* Footer */
  .footer {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%);
    color: rgba(255,255,255,0.8);
    border-top: 1px solid rgba(255,255,255,0.1);
    margin-top: 3rem;
  }
  .footer .brand-footer {
    font-family: 'Dancing Script', cursive;
    font-size: 1.5rem;
    font-weight: 700;
    color: #fcd34d;
  }
  .footer .text-muted {
    color: rgba(255,255,255,0.6) !important;
  }
  .footer a {
    color: #fcd34d;
    text-decoration: none;
  }
  .footer a:hover {
    text-decoration: underline;
  }

  /* Nafasi ya flash messages */
  .flash-container {
    max-width: 1200px;
    margin: 1rem auto 0;
    padding: 0 1rem;
  }
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
      <span class="brand-icon">🎴</span> <?= SITE_NAME ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
        <?php if ($user): ?>
          <?php if (isAdmin()): ?>
            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/"><i class="fas fa-tachometer-alt me-1"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/cards.php"><i class="fas fa-tasks me-1"></i>Manage Cards</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/templates.php"><i class="fas fa-palette me-1"></i>Templates</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/users.php"><i class="fas fa-users me-1"></i>Users</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/user/create-card.php"><i class="fas fa-plus-circle me-1"></i>Tengeneza Kadi</a></li>
            <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/user/my-cards.php"><i class="fas fa-layer-group me-1"></i>Kadi Zangu</a></li>
          <?php endif; ?>
          <li class="nav-item">
            <a class="nav-link position-relative" href="<?= SITE_URL ?>/notifications.php">
              <i class="fas fa-bell"></i>
              <?php if ($notif_count > 0): ?>
                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle"><?= $notif_count ?></span>
              <?php endif; ?>
            </a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
              <div class="avatar-sm"><?= strtoupper(substr($user['full_name'],0,1)) ?></div>
              <span class="d-none d-lg-inline"><?= explode(' ',$user['full_name'])[0] ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow">
              <li><h6 class="dropdown-header"><?= sanitize($user['full_name']) ?></h6></li>
              <li><a class="dropdown-item" href="<?= SITE_URL ?>/profile.php"><i class="fas fa-user me-2"></i>Profaili</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Toka</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/login.php">Ingia</a></li>
          <li class="nav-item"><a class="btn btn-accent ms-2" href="<?= SITE_URL ?>/register.php">Jiandikishe</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="flex-grow-1">
  <?php if ($flash = flash()): ?>
    <div class="flash-container"><?= $flash ?></div>
  <?php endif; ?>