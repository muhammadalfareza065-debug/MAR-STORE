<?php /* $judul & $halaman diset sebelum include */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'MAR STORE') ?> | MAR STORE</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar"><span>FREE ONGKIR UNTUK PEMBELIAN DI ATAS Rp 500.000</span></div>
<header class="head">
  <div class="head-right">
    <?php if (!empty($_SESSION['admin'])): ?>
      <a href="admin.php">KELOLA PRODUK</a><a href="logout.php">LOGOUT</a>
    <?php else: ?>
      <a href="login.php">LOGIN ADMIN</a>
    <?php endif; ?>
  </div>
  <a class="logo" href="index.php">MAR STORE</a>
  <nav class="menu">
    <a href="index.php#produk" class="<?= ($halaman ?? '') === 'home' ? 'on' : '' ?>">SHOP</a>
    <a href="index.php?kategori=Baju#produk">BAJU</a>
    <a href="index.php?kategori=Jaket#produk">JAKET</a>
    <a href="index.php?kategori=Celana#produk">CELANA</a>
    <a href="about.php" class="<?= ($halaman ?? '') === 'about' ? 'on' : '' ?>">ABOUT</a>
    <?php if (!empty($_SESSION['admin'])): ?><a href="admin.php" class="<?= ($halaman ?? '') === 'admin' ? 'on' : '' ?>">ADMIN</a><?php endif; ?>
  </nav>
</header>
