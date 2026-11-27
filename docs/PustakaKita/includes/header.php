<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Dashboard';
$current = basename($_SERVER['PHP_SELF']);
$notice = take_flash();
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> | PustakaKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <script src="assets/app.js" defer></script>
</head>

<body>
  <div class="app-shell">
    <aside class="sidebar">
      <a class="brand" href="index.php"><span class="brand-mark">P</span><span>Pustaka<span class="brand-light">Kita</span><small>LIBRARY MANAGEMENT</small></span></a>
      <div class="side-label">MENU UTAMA</div>
      <nav class="nav-menu">
        <a class="<?= $current === 'index.php' ? 'active' : '' ?>" href="index.php"><span>▦</span> Ringkasan</a>
        <a class="<?= $current === 'books.php' ? 'active' : '' ?>" href="books.php"><span>▤</span> Data Buku</a>
        <a class="<?= $current === 'members.php' ? 'active' : '' ?>" href="members.php"><span>♙</span> Data Anggota</a>
        <a class="<?= $current === 'loans.php' ? 'active' : '' ?>" href="loans.php"><span>⇄</span> Peminjaman</a>
      </nav>
      <div class="sidebar-note">
        <div class="note-icon">✦</div><strong>Ruang untuk bertumbuh.</strong>
        <p>Temukan pengetahuan baru dari setiap halaman.</p>
      </div>
      <div class="sidebar-bottom">PustakaKita <span>v1.0</span></div>
    </aside>
    <main class="main-area">
      <header class="topbar">
        <div>
          <div class="eyebrow">SISTEM INFORMASI PERPUSTAKAAN</div>
          <h1><?= e($pageTitle) ?></h1>
        </div>
        <div class="profile-chip">
          <div class="avatar">SA</div>
          <div><strong>Administrator</strong><small>Pengelola Perpustakaan</small></div>
        </div>
      </header>
      <?php if ($notice): ?>
        <div class="alert <?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
      <?php endif; ?>
      <div class="page-content">