<?php
include "koneksi.php";

// ======================================
// MENGAMBIL DATA REKOMENDASI DARI DATABASE
// ======================================
$query = mysqli_query($conn, "
    SELECT *
    FROM rekomendasi
    ORDER BY urutan ASC, id ASC
");

if (!$query) {
    die("Gagal mengambil data rekomendasi: " . mysqli_error($conn));
}

$wisata = [];
$daftarKategori = [];

while ($data = mysqli_fetch_assoc($query)) {
    $wisata[] = $data;

    if (!empty($data['kategori'])) {
        $daftarKategori[] = $data['kategori'];
    }
}

$daftarKategori = array_unique($daftarKategori);

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rekomendasi Wisata Bandung</title>

    <link href="Asset/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(rgba(255, 255, 255, .75), rgba(255, 255, 255, .75)),
                url("background.jpg") center / cover fixed;
        }

        .container {
            width: 88%;
            max-width: 1200px;
            margin: 40px auto;
            flex: 1;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #718096;
            font-size: 14px;
            line-height: 1.7;
        }

        .btn,
        .card {
            transition: 0.3s;
        }

        .btn {
            display: inline-block;
            background: #2879BB;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            margin-top: 15px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #1B5D95;
            transform: translateY(-2px);
            color: white;
        }

        .filter {
            display: flex;
            gap: 15px;
            margin: 25px 0;
        }

        .filter input,
        .filter select {
            padding: 12px;
            border: 1px solid #CBD5E0;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .filter input {
            width: 70%;
        }

        .filter select {
            width: 30%;
        }

        .wisata-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-banner {
            width: 100%;
            height: 190px;
            object-fit: cover;
            display: block;
            background: #E1F0FC;
        }

        .card-content {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-content h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .card-content p {
            color: #718096;
            font-size: 13px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .label {
            display: inline-block;
            background: #E1F0FC;
            color: #2879BB;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            margin-top: 10px;
            align-self: flex-start;
        }

        .deskripsi {
            margin-top: 12px !important;
            color: #4A5568 !important;
            font-size: 14px !important;
            background: #F8FAFC;
            padding: 10px;
            border-radius: 6px;
        }

        #pesan {
            color: #718096;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .wisata-list {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter {
                flex-direction: column;
            }

            .filter input,
            .filter select {
                width: 100%;
            }
        }

        @media (max-width: 500px) {
            .wisata-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="logo">📍 Jelajah Bandung</div>

        <nav>
            <a href="beranda.php">Beranda</a>
            <a href="sejarah.php">Sejarah</a>
            <a href="data_wisata.php">Data Wisata</a>
            <a href="rekomendasi.php" class="active">Rekomendasi</a>
            <a href="lokasi.php">Lokasi</a>
            <a href="review.php">Review</a>
            <a href="admin/login.php">Admin</a>
        </nav>
    </header>

    <!-- KONTEN REKOMENDASI -->
    <section class="container">

        <h1 class="fw-bold">Rekomendasi Wisata Bandung</h1>

        <p class="subtitle">
            Temukan berbagai tempat wisata menarik di Kota Bandung
            untuk mengisi waktu liburanmu!
        </p>

        <!-- PENCARIAN -->
        <div class="filter">

            <input
                type="text"
                id="cari"
                class="form-control"
                placeholder="Cari tempat wisata..."
            >

            <select id="kategori" class="form-select">

                <option value="Semua">Semua Kategori</option>

                <?php foreach ($daftarKategori as $kategori): ?>
                    <option value="<?= e($kategori); ?>">
                        <?= e($kategori); ?>
                    </option>
                <?php endforeach; ?>

            </select>

        </div>

        <!-- DAFTAR WISATA -->
        <div id="daftarWisata" class="wisata-list">

            <?php if (count($wisata) > 0): ?>

                <?php foreach ($wisata as $index => $item): ?>

                    <div class="card wisata-item"
                        data-nama="<?= e(strtolower($item['nama_wisata'])); ?>"
                        data-kategori="<?= e($item['kategori']); ?>">

                        <?php if (!empty($item['foto'])): ?>

                            <img
                                src="uploads/rekomendasi/<?= e(basename($item['foto'])); ?>"
                                alt="<?= e($item['nama_wisata']); ?>"
                                class="card-banner"
                                onerror="this.style.display='none';"
                            >

                        <?php else: ?>

                            <div class="card-banner"
                                style="display:flex;align-items:center;justify-content:center;color:#2879BB;font-weight:bold;">
                                📍 Jelajah Bandung
                            </div>

                        <?php endif; ?>

                        <div class="card-content">

                            <h3><?= e($item['nama_wisata']); ?></h3>

                            <p>
                                <strong>📍 Lokasi:</strong>
                                <?= e($item['lokasi']); ?>
                            </p>

                            <p>
                                <strong>🕒 Jam Operasional:</strong>
                                <?= e($item['jam_operasional'] ?? '-'); ?>
                            </p>

                            <p>
                                <strong>🎟️ HTM:</strong>
                                <?= e($item['htm'] ?? '-'); ?>
                            </p>

                            <span class="label">
                                <?= e($item['kategori']); ?>
                            </span>

                            <p class="deskripsi"
                                id="deskripsi-<?= $index; ?>"
                                style="display: none;">

                                <?= e($item['catatan']); ?>

                            </p>

                            <button
                                class="btn"
                                type="button"
                                onclick="lihatDeskripsi(<?= $index; ?>)">

                                Lihat Deskripsi

                            </button>

                        </div>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p id="pesan">
                    Belum ada rekomendasi wisata.
                </p>

            <?php endif; ?>

        </div>

        <p id="pesanTidakDitemukan" style="display:none;">
            Wisata tidak ditemukan.
        </p>

    </section>

    <!-- FOOTER -->
    <footer>
        <h3>📍 Jelajah Bandung</h3>
        <p>Jelajah Wisata Sekitar PT INTI Bandung</p>
        <div class="footer-line"></div>
        <p class="copyright">
            © 2026 Jelajah Bandung
        </p>
    </footer>

    <script src="Asset/js/bootstrap.bundle.min.js"></script>

    <script>

        // TOMBOL LIHAT DESKRIPSI
        function lihatDeskripsi(index) {

            const teks = document.getElementById("deskripsi-" + index);

            if (teks.style.display === "none") {
                teks.style.display = "block";
            } else {
                teks.style.display = "none";
            }

        }

        // PENCARIAN DAN FILTER
        const inputCari = document.getElementById("cari");
        const pilihKategori = document.getElementById("kategori");
        const pesanTidakDitemukan = document.getElementById("pesanTidakDitemukan");

        function filterWisata() {

            const kata = inputCari.value.toLowerCase().trim();
            const kategoriDipilih = pilihKategori.value;

            const semuaWisata = document.querySelectorAll(".wisata-item");

            let jumlahTampil = 0;

            semuaWisata.forEach(item => {

                const nama = item.dataset.nama;
                const kategori = item.dataset.kategori;

                const cocokNama = nama.includes(kata);

                const cocokKategori =
                    kategoriDipilih === "Semua" ||
                    kategori === kategoriDipilih;

                if (cocokNama && cocokKategori) {
                    item.style.display = "flex";
                    jumlahTampil++;
                } else {
                    item.style.display = "none";
                }

            });

            pesanTidakDitemukan.style.display =
                jumlahTampil === 0 ? "block" : "none";

        }

        inputCari.addEventListener("input", filterWisata);
        pilihKategori.addEventListener("change", filterWisata);

    </script>

</body>
</html>
