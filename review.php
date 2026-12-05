<?php
include "koneksi.php";

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

$pesanSukses = "";
$pesanError = "";

// ======================================
// PROSES KIRIM REVIEW
// ======================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $wisata_id = (int) ($_POST['wisata_id'] ?? 0);
    $rating = (int) ($_POST['rating'] ?? 0);
    $pesan = trim($_POST['pesan'] ?? '');

    if (
        $nama !== "" &&
        filter_var($email, FILTER_VALIDATE_EMAIL) &&
        $wisata_id > 0 &&
        $rating >= 1 &&
        $rating <= 5 &&
        $pesan !== ""
    ) {

        $cekWisata = mysqli_prepare(
            $conn,
            "SELECT id FROM wisata WHERE id = ?"
        );

        mysqli_stmt_bind_param($cekWisata, "i", $wisata_id);
        mysqli_stmt_execute($cekWisata);

        $hasilWisata = mysqli_stmt_get_result($cekWisata);

        if (mysqli_num_rows($hasilWisata) > 0) {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO review
                (nama, email, wisata_id, rating, pesan, tanggal, status)
                VALUES (?, ?, ?, ?, ?, NOW(), 'ditampilkan')"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssiis",
                $nama,
                $email,
                $wisata_id,
                $rating,
                $pesan
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: review.php?berhasil=1");
                exit;
            } else {
                $pesanError = "Review gagal dikirim. Silakan coba lagi.";
            }

        } else {
            $pesanError = "Wisata yang dipilih tidak ditemukan.";
        }

    } else {
        $pesanError = "Mohon isi semua kolom dengan benar.";
    }
}

// ======================================
// PESAN BERHASIL
// ======================================
if (isset($_GET['berhasil'])) {
    $pesanSukses = "Ulasan berhasil dikirim!";
}

// ======================================
// AMBIL DATA WISATA
// ======================================
$queryWisata = mysqli_query(
    $conn,
    "SELECT id, nama FROM wisata ORDER BY nama ASC"
);

// ======================================
// AMBIL REVIEW PENGUNJUNG
// ======================================
$queryReview = mysqli_query(
    $conn,
    "SELECT review.*, wisata.nama AS nama_wisata,
            wisata.lokasi AS lokasi_wisata
     FROM review
     INNER JOIN wisata ON review.wisata_id = wisata.id
     WHERE review.status = 'ditampilkan'
     ORDER BY review.tanggal DESC"
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review - Jelajah Bandung</title>

    <link href="Asset/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        .section-pad {
            padding: clamp(2.5rem, 5vw, 4rem) 0;
        }

        .section-pad > .container {
            max-width: 1200px;
        }

        .review-title {
            line-height: 1.4;
            margin-bottom: 2.5rem;
        }

        .contact-panel-heading {
            background: #102D50;
        }

        .contact-table td {
            padding: 1.25rem;
            line-height: 1.6;
            vertical-align: middle;
        }

        .contact-table tr + tr td {
            border-top: 1px solid #e8edf3;
        }

        .contact-table {
            table-layout: fixed;
        }

        .contact-table td {
            overflow-wrap: anywhere;
        }

        .contact-info-icon {
            display: grid;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            place-items: center;
            border-radius: 8px;
            background: #EAF2FA;
            color: #102D50;
        }

        .contact-info-icon svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.8;
        }

        .review-card {
            padding: 1.25rem;
        }

        .contact-form .form-label {
            margin-bottom: 0.6rem;
        }

        .btn-contact {
            background: #102D50;
            color: #fff;
            border-radius: 10px;
        }

        .btn-contact:hover {
            background: #173B61;
            color: #fff;
        }

        @media (max-width: 600px) {
            .contact-form {
                padding: 16px;
            }
        }

        body {
            background-image: linear-gradient(rgba(255, 255, 255, 0.75), rgba(255, 255, 255, 0.75)), url("background.jpg");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }
    </style>
</head>

<body>

    <header>

        <div class="logo">
            📍 Jelajah Bandung
        </div>

        <nav>
            <a href="beranda.php">Beranda</a>
            <a href="sejarah.php">Sejarah</a>
            <a href="data_wisata.php">Data Wisata</a>
            <a href="rekomendasi.php">Rekomendasi</a>
            <a href="lokasi.php">Lokasi</a>
            <a href="review.php" class="active">Review</a>
            <a href="admin/login.php">Admin</a>
        </nav>

    </header>

    <section class="section-pad">

        <div class="container">

            <div class="text-center review-title">
                <h2 class="fw-bold">
                    CERITA PENGALAMAN ANDA DI BANDUNG
                </h2>
            </div>

            <div class="row g-4">

                <!-- INFORMASI KONTAK DAN ULASAN -->
                <div class="col-lg-5">

                    <div class="contact-panel overflow-hidden rounded-4 bg-white shadow">

                        <div class="contact-panel-heading py-3 px-4 text-white">
                            <h4 class="fw-bold mb-0">
                                Informasi Kontak
                            </h4>
                        </div>

                        <table class="contact-table w-100 mb-0">

                            <tbody>

                                <tr>
                                    <td>
                                        <span class="d-flex align-items-center flex-wrap gap-2 fw-bold">

                                            <span class="contact-info-icon">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                                    <path d="m3 7 9 6 9-6"></path>
                                                </svg>
                                            </span>

                                            Email
                                        </span>
                                    </td>

                                    <td>jelajahbandung@gmail.com</td>
                                </tr>

                                <tr>
                                    <td>
                                        <span class="d-flex align-items-center flex-wrap gap-2 fw-bold">

                                            <span class="contact-info-icon">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <circle cx="18" cy="5" r="3"></circle>
                                                    <circle cx="6" cy="12" r="3"></circle>
                                                    <circle cx="18" cy="19" r="3"></circle>
                                                    <path d="m8.7 10.7 6.6-4.4M8.7 13.3l6.6 4.4"></path>
                                                </svg>
                                            </span>

                                            Media Sosial
                                        </span>
                                    </td>

                                    <td>
                                        Instagram: Jelajah Bandung<br>
                                        Facebook: Jelajah Bandung
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <!-- ULASAN PENGUNJUNG -->
                    <div class="mt-4">

                        <div class="mb-3">
                            <h3 class="fw-bold">Ulasan Pengunjung</h3>
                        </div>

                        <div class="d-grid gap-3">

                            <?php if ($queryReview && mysqli_num_rows($queryReview) > 0): ?>

                                <?php while ($review = mysqli_fetch_assoc($queryReview)): ?>

                                    <div class="review-card bg-white border rounded-3 shadow-sm">

                                        <div class="d-flex justify-content-between align-items-center mb-2">

                                            <div>
                                                <strong>
                                                    <?= e($review['nama']) ?>
                                                </strong>

                                                <div class="text-secondary small">
                                                    📍 <?= e($review['nama_wisata']) ?>
                                                    · <?= e($review['lokasi_wisata']) ?>
                                                </div>
                                            </div>

                                            <span class="text-warning">
                                                <?= str_repeat("★", (int)$review['rating']) ?>
                                                <?= str_repeat("☆", 5 - (int)$review['rating']) ?>
                                            </span>

                                        </div>

                                        <p class="text-secondary small mb-0">
                                            <?= nl2br(e($review['pesan'])) ?>
                                        </p>

                                    </div>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <div class="review-card bg-white border rounded-3 shadow-sm">
                                    <p class="text-secondary mb-0">
                                        Belum ada ulasan dari pengunjung.
                                    </p>
                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

                <!-- FORM KIRIM REVIEW -->
                <div class="col-lg-7">

                    <div class="contact-panel overflow-hidden rounded-4 bg-white shadow">

                        <div class="contact-panel-heading py-3 px-4 text-white">
                            <h4 class="fw-bold mb-0">
                                Kirim Review dan Saran
                            </h4>
                        </div>

                        <form id="formKontak" class="contact-form p-4" method="POST" action="review.php">

                            <div class="row g-4 mx-0">

                                <div class="col-md-6">

                                    <label for="nama" class="form-label fw-bold">
                                        Nama Lengkap
                                    </label>

                                    <input
                                        type="text"
                                        id="nama"
                                        name="nama"
                                        class="form-control"
                                        autocomplete="name"
                                        placeholder="Masukkan nama lengkap"
                                        required
                                    >

                                </div>

                                <div class="col-md-6">

                                    <label for="email" class="form-label fw-bold">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        class="form-control"
                                        autocomplete="email"
                                        placeholder="contoh@gmail.com"
                                        required
                                    >

                                </div>

                                <div class="col-12">

                                    <label for="wisata_id" class="form-label fw-bold">
                                        Wisata yang Dikunjungi
                                    </label>

                                    <select id="wisata_id" name="wisata_id" class="form-select" required>

                                        <option value="" selected disabled>
                                            Pilih wisata yang dikunjungi
                                        </option>

                                        <?php if ($queryWisata): ?>

                                            <?php while ($wisata = mysqli_fetch_assoc($queryWisata)): ?>

                                                <option value="<?= (int)$wisata['id'] ?>">
                                                    <?= e($wisata['nama']) ?>
                                                </option>

                                            <?php endwhile; ?>

                                        <?php endif; ?>

                                    </select>

                                </div>

                                <div class="col-12">

                                    <label for="rating" class="form-label fw-bold">
                                        Rating
                                    </label>

                                    <select id="rating" name="rating" class="form-select" required>

                                        <option value="" selected disabled>
                                            Pilih rating
                                        </option>

                                        <option value="5">★★★★★ (5/5)</option>
                                        <option value="4">★★★★☆ (4/5)</option>
                                        <option value="3">★★★☆☆ (3/5)</option>
                                        <option value="2">★★☆☆☆ (2/5)</option>
                                        <option value="1">★☆☆☆☆ (1/5)</option>

                                    </select>

                                </div>

                                <div class="col-12">

                                    <label for="pesan" class="form-label fw-bold">
                                        Ulasan
                                    </label>

                                    <textarea
                                        id="pesan"
                                        name="pesan"
                                        class="form-control"
                                        rows="5"
                                        placeholder="Tuliskan ulasan atau saran Anda..."
                                        required
                                    ></textarea>

                                </div>

                            </div>

                            <button type="submit" class="btn btn-contact border-0 fw-bold w-100 mt-3">
                                Kirim Ulasan
                            </button>

                        </form>

                        <?php if ($pesanSukses !== ""): ?>

                            <div class="alert alert-success mx-4 mb-4">
                                <?= e($pesanSukses) ?>
                            </div>

                        <?php endif; ?>

                        <?php if ($pesanError !== ""): ?>

                            <div class="alert alert-danger mx-4 mb-4">
                                <?= e($pesanError) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <footer>

        <h3>📍 Jelajah Bandung</h3>

        <p>
            Jelajah Wisata Sekitar PT INTI Bandung
        </p>

        <div class="footer-line"></div>

        <p class="copyright">
            © 2026 Jelajah Bandung
        </p>

    </footer>

    <script src="Asset/js/bootstrap.bundle.min.js"></script>

</body>
</html>
