<?php
include "auth.php";
include "../koneksi.php";

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

$pesan = "";

// PROSES EDIT REVIEW
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $rating = (int) $_POST['rating'];
    $isi = trim($_POST['pesan']);

    if ($id > 0 && $nama !== "" && $email !== "" && $isi !== "" && $rating >= 1 && $rating <= 5) {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE review SET nama=?, email=?, rating=?, pesan=? WHERE id=?"
        );

        mysqli_stmt_bind_param($stmt, "sissi", $nama, $email, $rating, $isi, $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: review.php?pesan=edit");
            exit;
        } else {
            $pesan = "Ulasan gagal diperbarui.";
        }
    } else {
        $pesan = "Periksa kembali data yang Anda masukkan.";
    }
}

// PROSES HAPUS REVIEW
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM review WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: review.php?pesan=hapus");
        exit;
    } else {
        $pesan = "Ulasan gagal dihapus.";
    }
}

// AMBIL DATA REVIEW YANG AKAN DIEDIT
$dataEdit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM review WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $hasilEdit = mysqli_stmt_get_result($stmt);
    $dataEdit = mysqli_fetch_assoc($hasilEdit);
}

// AMBIL SEMUA REVIEW
$queryReview = mysqli_query(
    $conn,
    "SELECT review.*, wisata.nama AS nama_wisata
     FROM review
     INNER JOIN wisata ON review.wisata_id = wisata.id
     ORDER BY review.tanggal DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Ulasan - Jelajah Bandung</title>

    <link rel="stylesheet" href="../Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="style_admin.css">
</head>

<body>

<header>
    <div class="logo">📍 Jelajah Bandung</div>

    <nav>
        <a href="beranda.php">Beranda</a>
        <a href="sejarah.php">Sejarah</a>
        <a href="wisata.php">Data Wisata</a>
        <a href="rekomendasi.php">Rekomendasi</a>
        <a href="lokasi.php">Lokasi</a>
        <a href="review.php" class="active">Ulasan</a>
        <a href="logout.php">Keluar</a>
    </nav>
</header>

<div class="main-content">

    <div class="topbar">
        <h2>Kelola Ulasan Pengunjung</h2>
        <p>Lihat dan kelola ulasan yang dikirim pengunjung.</p>
    </div>

    <div class="content-card">

        <?php if ($pesan !== ""): ?>
            <div class="alert alert-danger">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'edit'): ?>
            <div class="alert alert-success">Ulasan berhasil diperbarui.</div>
        <?php elseif (isset($_GET['pesan']) && $_GET['pesan'] === 'hapus'): ?>
            <div class="alert alert-success">Ulasan berhasil dihapus.</div>
        <?php endif; ?>

        <?php if ($dataEdit): ?>

            <h3>Ubah Ulasan Pengunjung</h3>

            <form method="POST" action="review.php">

                <input type="hidden" name="id"
                       value="<?= (int)$dataEdit['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= e($dataEdit['nama']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= e($dataEdit['email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rating</label>
                    <select name="rating" class="form-control" required>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?= $i ?>"
                                <?= ((int)$dataEdit['rating'] === $i) ? 'selected' : '' ?>>
                                <?= $i ?> Bintang
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Ulasan</label>
                    <textarea name="pesan" class="form-control"
                              rows="4" required><?= e($dataEdit['pesan']) ?></textarea>
                </div>

                <button type="submit" name="edit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="review.php" class="btn btn-secondary">
                    Batal
                </a>

            </form>

            <hr>

        <?php endif; ?>

        <h3>Ulasan Pengunjung</h3>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Wisata</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($queryReview && mysqli_num_rows($queryReview) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($review = mysqli_fetch_assoc($queryReview)): ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($review['nama']) ?></td>
                                <td><?= e($review['email']) ?></td>
                                <td><?= e($review['nama_wisata']) ?></td>
                                <td><?= (int)$review['rating'] ?> / 5</td>
                                <td><?= e($review['pesan']) ?></td>
                                <td><?= e($review['tanggal']) ?></td>

                                <td>
                                    <a href="review.php?edit=<?= (int)$review['id'] ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form method="POST" action="review.php"
                                          style="display:inline;"
                                          onsubmit="return confirm('Hapus ulasan ini?')">

                                        <input type="hidden" name="id"
                                               value="<?= (int)$review['id'] ?>">

                                        <button type="submit" name="hapus"
                                                class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada review dari pengunjung.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>
</div>

<script src="../Asset/js/bootstrap.bundle.min.js"></script>

</body>
</html>
