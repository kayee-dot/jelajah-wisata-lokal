<?php
include "koneksi.php";

// Mengambil data wisata dari database
$query = mysqli_query($conn, "SELECT * FROM wisata ORDER BY id ASC");

$dataWisata = [];

while ($data = mysqli_fetch_assoc($query)) {
    $dataWisata[] = $data;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Wisata - Jelajah Bandung</title>
    <link href="Asset/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <!-- Memanggil Library Highcharts -->
    <script src="Asset/js/highcharts.js"></script>

    <style>
        body {
            background: linear-gradient(rgba(255, 255, 255, .75), 
            rgba(255, 255, 255, .75)),
                url("background.jpg")
                center / cover fixed;
        }

        .hero {
            min-height: 470px;
            padding: 50px 7%;
            background: linear-gradient(90deg, rgba(21, 41, 65, 0.92), rgba(108, 110, 113, 0.12)),
                url("bandung.jpg") center / cover no-repeat;
        }

        .table thead th {
            --bs-table-bg: #102d50;
            --bs-table-color: #fff;
        }

        .destination-title {
            font-family: "Times New Roman", Times, serif;
        }

        .hero-text {
            max-width: 600px;
        }

        .hero-text h1 {
            display: inline-block;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(2.25rem, 4.5vw, 3.75rem);
            font-weight: 500;
            line-height: 1.1;
            letter-spacing: 0.02em;
            text-shadow: 0 3px 18px rgba(0, 0, 0, 0.35);
        }

        #grafikSejarah { height: 400px; }
    </style>
</head>

<body>
    <!-- NAVBAR -->
<header>

    <!-- LOGO KIRI -->
    <div class="logo">
        📍 Jelajah Bandung
    </div>

    <!-- MENU KANAN -->
    <nav>
    <a href="beranda.php">Beranda</a>
    <a href="sejarah.php">Sejarah</a>
    <a href="data_wisata.php" class="active" >Data Wisata</a>
    <a href="rekomendasi.php">Rekomendasi</a>
    <a href="lokasi.php">Lokasi</a>
    <a href="review.php">Review</a>
    <a href="admin/login.php">Admin</a>
</nav>

</header>

    <!-- Banner Bandung -->
    <section class="hero d-flex align-items-center m-0 rounded-0 text-white" id="beranda">
        <div class="hero-text">
            <h1 class="mb-3">Jelajahi Bandung</h1>

            <p class="mb-0">
                Temukan berbagai tempat wisata menarik di sekitar
                kampus PT INTI Bandung, mulai dari wisata sejarah,
                budaya, taman, hingga tempat rekreasi.
            </p>
        </div>
    </section>

    <!-- Daftar Wisata -->
    <main class="container-xxl my-5 px-4 text-center" id="wisata">
        <h2 class="destination-title text-dark mb-1">Daftar Wisata Bandung</h2>
        <p class="text-secondary mb-4">
            Informasi nama tempat wisata, harga tiket masuk, dan lokasi
            wisata di Bandung.
        </p>

        <!-- Tabel Wisata -->
        <div class="table-responsive bg-white rounded-3 shadow-sm">
            <table class="table table-hover align-middle text-start mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Wisata</th>
                        <th>Kategori</th>
                        <th>Tahun Didirikan</th>
                        <th>Harga Tiket</th>
                        <th>Lokasi</th>
                    </tr>
                </thead>

            <tbody>
                <?php
                $no = 1;

                foreach ($dataWisata as $data) {
                 ?>
        <tr>
            <td><?= $no++; ?></td>

            <td>
                <?= htmlspecialchars($data['nama']); ?>
            </td>

            <td>
                <?= htmlspecialchars($data['kategori']); ?>
            </td>

            <td>
                <?= htmlspecialchars($data['tahun_didirikan'] ?? '-'); ?>
            </td>

            <td>
                <?= htmlspecialchars($data['harga_tiket'] ?: 'Gratis'); ?>
            </td>

            <td>
                <?php
                $urlLokasi = "https://www.google.com/maps/search/?api=1&query="
                    . urlencode($data['nama'] . ", Bandung");
                ?>

                <a href="<?= htmlspecialchars($urlLokasi); ?>"
                   target="_blank"
                   rel="noopener noreferrer">
                    Lihat Lokasi
                </a>
            </td>
        </tr>
    <?php } ?>

    <?php if (empty($dataWisata)) { ?>
        <tr>
            <td colspan="6" class="text-center">
                Belum ada data wisata.
            </td>
        </tr>
    <?php } ?>
</tbody>
            </table>
        </div>

            <!-- Grafik Wisata -->
        <section class="card border-0 shadow-sm mt-5 p-4 text-center color-dark">
         <h2 class="destination-title text-dark mb-1"> Tahun Berdirinya Destinasi Wisata Bandung</h2>

    <p class="text-secondary mb-5">
        Statistik tahun berdirinya beberapa tempat wisata
        di Kota Bandung.
    </p>

    <div id="grafikSejarah"></div>
</section>
    </main>

    <!-- Footer -->
    <footer>
        <h3>📍Jelajah Bandung</h3>
        <p>Jelajah Wisata Sekitar PT INTI Bandung</p>
        <div class="footer-line"></div>
        <p>© 2026 Jelajah Bandung</p>
    </footer>

    <!-- JavaScript -->
    <script src="Asset/js/bootstrap.bundle.min.js"></script>
    <?php
// Mengambil nama wisata untuk kategori grafik
        $namaWisata = array_column($dataWisata, 'nama');

// Mengambil tahun berdirinya wisata
        $tahunWisata = array_map(
        function ($item) {
        return $item['tahun_didirikan'] !== null
            ? (int) $item['tahun_didirikan']
            : null;
    },
    $dataWisata
    );
    ?>

    <script>
    // Data grafik berasal dari database
    const namaWisata = <?= json_encode(
        $namaWisata,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ); ?>;

    const tahunWisata = <?= json_encode($tahunWisata); ?>;

       // Menampilkan Grafik Wisata
    Highcharts.chart('grafikSejarah', {
    chart: {
        type: 'column'
    },

    title: {
        text: null
    },

    xAxis: {
     categories: namaWisata

    },

   yAxis: {
    min: 1900,
    title: {
        text: 'Tahun Berdiri'
    }
    },

    legend: {
        enabled: false
    },

    tooltip: {
         formatter: function () {
            return this.y;
        }
    },

    series: [{
        name : 'Tahun Berdiri',
        data : tahunWisata
    }],

    credits: {
        enabled: false
    }
});
    </script>
</body>
</html>