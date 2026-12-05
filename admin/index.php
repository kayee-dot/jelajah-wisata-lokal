<?php
include "auth.php";
include "../koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Jelajah Bandung</title>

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
        <a href="beranda.php">Beranda</a>
        <a href="sejarah.php">Sejarah</a>
        <a href="wisata.php">Data Wisata</a>
        <a href="rekomendasi.php">Rekomendasi</a>
        <a href="lokasi.php">Lokasi</a>
        <a href="review.php">Ulasan</a>
        <a href="logout.php">Keluar</a>
</nav>
</header>

<!-- KONTEN UTAMA -->
<main class="main-content">

    <div class="topbar">
        <div>
            <h2>Panel Admin</h2>
            <p>Kelola konten Jelajah Bandung dari sini.</p>
    </div>
</div>
    <!-- KARTU RINGKASAN -->
    
<!-- MENU PENGELOLAAN HALAMAN ANGGOTA -->
<div class="content-card mb-4"> 
    <section class="menu-section">
    <div class="menu-header">
        <div>
            <h2>Menu Pengelolaan</h2>
            <p>Pilih bagian yang ingin Anda kelola.</p>
        </div>
        <span class="menu-label">MENU</span>
    </div>

    <div class="menu-grid">

        <a href="beranda.php" class="menu-card">
            <div class="menu-icon icon-beranda">🏠</div>
            <div class="menu-info">
                <h3>Konten Beranda</h3>
                <p>Atur judul dan tombol yang tampil di halaman utama.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="sejarah.php" class="menu-card">
            <div class="menu-icon icon-sejarah">📜</div>
            <div class="menu-info">
                <h3>Sejarah Bandung</h3>
                <p>Atur informasi sejarah Kota Bandung.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="rekomendasi.php" class="menu-card">
            <div class="menu-icon icon-rekomendasi">⭐</div>
            <div class="menu-info">
                <h3>Rekomendasi Wisata</h3>
                <p>Pilih tempat wisata untuk ditampilkan sebagai rekomendasi.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="lokasi.php" class="menu-card">
            <div class="menu-icon icon-lokasi">📍</div>
            <div class="menu-info">
                <h3>Lokasi Wisata</h3>
                <p>Atur alamat dan koordinat tempat wisata.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="review.php" class="menu-card">
            <div class="menu-icon icon-review">💬</div>
            <div class="menu-info">
                <h3>Ulasan Pengunjung</h3>
                <p>Lihat dan kelola ulasan yang dikirim pengunjung.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

        <a href="wisata.php" class="menu-card">
            <div class="menu-icon icon-review">✨</div>
            <div class="menu-info">
                <h3>Tempat Wisata</h3>
                <p>Tambah, ubah, atau hapus data tempat wisata.</p>
            </div>
            <span class="menu-arrow">→</span>
        </a>

    </div>
</section>

   