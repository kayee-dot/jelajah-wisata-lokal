
<?php
include "koneksi.php";

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

// Mengambil data sejarah dari database
$querySejarah = mysqli_query(
    $conn,
    "SELECT * FROM sejarah ORDER BY urutan ASC, id ASC"
);

if (!$querySejarah) {
    die("Gagal mengambil data sejarah: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah Kota Bandung</title>
    <link href="Asset/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background-image:
                linear-gradient(rgba(255, 255, 255, .75), rgba(255, 255, 255, .75)),
                url("background.jpg");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }

        .judul {
            padding-top: 40px;
            padding-bottom: 24px;
        }

        .judul h1 {
            color: #344b68;
            margin-bottom: 10px;
        }

        .history-card {
            background: white;
            border-radius: 10px;
            border-left: 5px solid #5688ad;
            box-shadow: 0 2px 8px #00000015;
        }

        .history-card .card-body {
            padding: 25px;
        }

        .history-card h2 {
            color: #344b68;
            margin-bottom: 1rem;
        }

        .history-card p {
            line-height: 1.7;
            text-align: justify;
        }

        .history-timeline .card-body {
            padding-bottom: 0;
        }

        .history-item {
            padding: 18px 25px;
            border-left: 0;
            border-right: 0;
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-item h3 {
            color: #456b8e;
            font-size: 17px;
            margin-bottom: 8px;
        }

        .history-item p {
            font-size: 14px;
            margin-bottom: 0;
        }

        @media (max-width: 575.98px) {
            .history-card .card-body {
                padding: 20px;
            }

            .history-item {
                padding: 16px 20px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header>
        <div class="logo">
            📍 Jelajah Bandung
        </div>

        <nav>
            <a href="beranda.php">Beranda</a>
            <a href="sejarah.php" class="active">Sejarah</a>
            <a href="data_wisata.php">Data Wisata</a>
            <a href="rekomendasi.php">Rekomendasi</a>
            <a href="lokasi.php">Lokasi</a>
            <a href="review.php">Review</a>
            <a href="admin/login.php">Admin</a>
        </nav>
    </header>

    <!-- JUDUL -->
    <section class="judul container-fluid px-3 px-md-5 text-center">
        <h1 class="mb-2 fw-bold">Sejarah Kota Bandung</h1>
        <p class="mb-0">
            Mengenal perjalanan dan perkembangan Kota Bandung dari masa ke masa.
        </p>
    </section>

    <main class="container-fluid px-3 px-md-5 pb-4 flex-grow-1">
        <div class="row justify-content-center g-4">

            <!-- SEJARAH SINGKAT -->
            <div class="col-12 col-xl-10">
                <section class="card history-card">
                    <div class="card-body">
                        <h2>🏛️ Sejarah Kota Bandung</h2>
                        <p class="mb-0">
                            Kota Bandung merupakan ibu kota Provinsi Jawa Barat
                            yang memiliki sejarah panjang. Kota ini dikenal dengan
                            julukan Kota Kembang karena keindahan alam dan suasananya
                            yang sejuk. Bandung berkembang menjadi salah satu kota
                            besar di Indonesia dengan banyak peninggalan sejarah,
                            budaya, pendidikan, dan pariwisata.
                        </p>
                    </div>
                </section>
            </div>

            <!-- PERJALANAN SEJARAH DARI DATABASE -->
            <div class="col-12 col-xl-10">
                <section class="card history-card history-timeline">

                    <div class="card-body pb-0">
                        <h2 class="text-center">
                            🏛️ Perjalanan Sejarah Bandung
                        </h2>
                    </div>

                    <div class="list-group list-group-flush">

                        <?php if (mysqli_num_rows($querySejarah) > 0): ?>

                            <?php while ($item = mysqli_fetch_assoc($querySejarah)): ?>

                                <div class="list-group-item history-item">

                                    <h3>
                                        <?= e($item['ikon']); ?>
                                        <?= e($item['tahun']); ?>
                                        - <?= e($item['judul']); ?>
                                    </h3>

                                    <p>
                                        <?= nl2br(e($item['deskripsi'])); ?>
                                    </p>

                                </div>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <div class="list-group-item history-item text-center">
                                Belum ada data sejarah yang ditambahkan.
                            </div>

                        <?php endif; ?>

                    </div>
                </section>
            </div>

            <!-- PENUTUP -->
            <div class="col-12 col-xl-10">
                <section class="card history-card">
                    <div class="card-body">
                        <h2>🌿 Melestarikan Sejarah Bandung</h2>
                        <p class="mb-0">
                            Sejarah Kota Bandung mengajarkan kita tentang perjuangan
                            dan perkembangan masyarakatnya. Sebagai generasi muda,
                            kita perlu menjaga peninggalan sejarah dan melestarikan
                            budaya daerah agar tetap dikenal generasi berikutnya.
                        </p>
                    </div>
                </section>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer>
        <h3>📍 Jelajah Bandung</h3>
        <p>Jelajah Wisata Sekitar PT INTI Bandung</p>
        <div class="footer-line"></div>
        <p class="copyright">
            ©️ 2026 Jelajah Bandung
        </p>
    </footer>

    <script src="Asset/js/bootstrap.bundle.min.js"></script>
</body>
</html>
