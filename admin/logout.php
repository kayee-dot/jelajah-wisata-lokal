<?php
session_start();

$_SESSION = [];
session_destroy();

header("Location: ../beranda.php");
exit;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Jelajah Bandung</title>

    <link href="../Asset/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>

<!-- NAVBAR -->
<header>
    <div class="logo">
        📍 Jelajah Bandung
    </div>
    <nav>
            <a href="index.php" class="active">Admin</a>
            <a href="../beranda.php">Beranda</a>
            <a href="../sejarah.html">Sejarah</a>
            <a href="../data_wisata.php">Data Wisata</a>
            <a href="../">Rekomendasi</a>
            <a href="../lokasi.html">Lokasi</a>
            <a href="../review.html">Review</a>
            <a href="logout.php">Admin</a>
</nav>
</header>

<!-- KONTEN UTAMA -->
<main class="main-content">

    <div class="topbar">
        <div>
            <h2>Dashboard Admin</h2>
            <p>Selamat datang di halaman pengelolaan Jelajah Bandung.</p>
    </div>
</div>
    <!-- KARTU RINGKASAN -->
    
<!-- MENU PENGELOLAAN HALAMAN ANGGOTA -->
<div class="content-card mb-4"> 
    <section class="menu-section">
    <div class="menu-header">
        <div>
            <h2>Pengelolaan Halaman Admin </h2>
            <p>Pilih halaman yang ingin dikelola melalui menu berikut.</p>
        </div>
        <span class="menu-label">MENU ADMIN</span>
    </div>

    <div class="menu-grid">

        <a href="beranda.php" class="menu-card">
            <div class="menu-icon icon-beranda">🏠</div>
            <div class="menu-info">
                <h3>Data Beranda</h3>
                <p>Kelola data dan informasi halaman utama.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="sejarah.php" class="menu-card">
            <div class="menu-icon icon-sejarah">📜</div>
            <div class="menu-info">
                <h3>Data Sejarah</h3>
                <p>Kelola informasi sejarah Kota Bandung.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="rekomendasi.php" class="menu-card">
            <div class="menu-icon icon-rekomendasi">⭐</div>
            <div class="menu-info">
                <h3>Data Rekomendasi</h3>
                <p>Kelola rekomendasi wisata pilihan.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="lokasi.php" class="menu-card">
            <div class="menu-icon icon-lokasi">📍</div>
            <div class="menu-info">
                <h3>Data Lokasi</h3>
                <p>Kelola informasi lokasi tempat wisata.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="review.php" class="menu-card">
            <div class="menu-icon icon-review">💬</div>
            <div class="menu-info">
                <h3>Data Review</h3>
                <p>Kelola ulasan dan komentar pengunjung.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="wisata.php" class="menu-card">
            <div class="menu-icon icon-review">✨</div>
            <div class="menu-info">
                <h3>Kelola Data Wisata</h3>
                <p>Kelola data wisata Kota Bandung.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

    </div>
</section>

   
