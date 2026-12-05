<?php
include "auth.php";
include "../koneksi.php";

// ======================================
// PROSES TAMBAH DATA
// ======================================
if (isset($_POST['tambah'])) {

    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $latitude = (float) $_POST['latitude'];
    $longitude = (float) $_POST['longitude'];
    $deskripsi = trim($_POST['deskripsi']);
    $urutan = $_POST['urutan'] === '' ? 0 : (int) $_POST['urutan'];

    if ($nama === '' || $alamat === '' ||
        $_POST['latitude'] === '' || $_POST['longitude'] === '') {
        header("Location: lokasi.php?status=kosong");
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        INSERT INTO lokasi
        (nama, alamat, latitude, longitude, deskripsi, urutan)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt, "ssddsi",
        $nama, $alamat, $latitude, $longitude, $deskripsi, $urutan
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: lokasi.php?status=tambah");
        exit;
    }

    header("Location: lokasi.php?status=gagal");
    exit;
}

// ======================================
// PROSES EDIT DATA
// ======================================
if (isset($_POST['edit'])) {

    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $latitude = (float) $_POST['latitude'];
    $longitude = (float) $_POST['longitude'];
    $deskripsi = trim($_POST['deskripsi']);
    $urutan = $_POST['urutan'] === '' ? 0 : (int) $_POST['urutan'];

    if ($nama === '' || $alamat === '' ||
        $_POST['latitude'] === '' || $_POST['longitude'] === '') {
        header("Location: lokasi.php?status=kosong");
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        UPDATE lokasi SET
            nama = ?,
            alamat = ?,
            latitude = ?,
            longitude = ?,
            deskripsi = ?,
            urutan = ?
        WHERE id = ?
    ");

    mysqli_stmt_bind_param(
        $stmt, "ssddsii",
        $nama, $alamat, $latitude, $longitude,
        $deskripsi, $urutan, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: lokasi.php?status=edit");
        exit;
    }

    header("Location: lokasi.php?status=gagal");
    exit;
}

// ======================================
// PROSES HAPUS DATA
// ======================================
if (isset($_POST['hapus'])) {

    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "
        DELETE FROM lokasi WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: lokasi.php?status=hapus");
        exit;
    }

    header("Location: lokasi.php?status=gagal");
    exit;
}

// ======================================
// MENGAMBIL DATA UNTUK FORM EDIT
// ======================================
$dataEdit = null;

if (isset($_GET['edit'])) {

    $idEdit = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn, "
        SELECT * FROM lokasi WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $idEdit);
    mysqli_stmt_execute($stmt);

    $hasilEdit = mysqli_stmt_get_result($stmt);
    $dataEdit = mysqli_fetch_assoc($hasilEdit);

    if (!$dataEdit) {
        header("Location: lokasi.php");
        exit;
    }
}

// ======================================
// MENENTUKAN TAMPILAN
// ======================================
$tampilkanForm = $dataEdit || isset($_GET['tambah']);

// ======================================
// MENGAMBIL DATA LOKASI
// ======================================
$queryJumlah = mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM lokasi
");

$jumlahLokasi = mysqli_fetch_assoc($queryJumlah)['total'];

$query = mysqli_query($conn, "
    SELECT * FROM lokasi
    ORDER BY urutan ASC, id ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Lokasi</title>

    <link href="../Asset/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
</head>

<body>

<!-- NAVBAR -->
<header>
    <div class="logo">📍 Jelajah Bandung</div>

    <nav>
        <a href="beranda.php">Beranda</a>
        <a href="sejarah.php">Sejarah</a>
        <a href="wisata.php">Data Wisata</a>
        <a href="rekomendasi.php">Rekomendasi</a>
        <a href="lokasi.php" class="active">Lokasi</a>
        <a href="review.php">Ulasan</a>
        <a href="logout.php">Keluar</a>
    </nav>
</header>

<main class="main-content">

    <div class="topbar">
        <div>
            <h2>
                <?= $tampilkanForm
                    ? ($dataEdit ? "Edit Lokasi" : "Tambah Lokasi")
                    : "Data Lokasi"; ?>
            </h2>

            <p>
                <?= $tampilkanForm
                    ? "Atur lokasi tempat wisata."
                    : "Daftar lokasi tempat wisata di Kota Bandung."; ?>
            </p>
        </div>
    </div>

    <!-- PESAN -->
    <?php if (isset($_GET['status'])): ?>

        <div class="alert alert-info">
            <?php
            if ($_GET['status'] == 'tambah') {
                echo "Data lokasi berhasil ditambahkan.";
            } elseif ($_GET['status'] == 'edit') {
                echo "Data lokasi berhasil diperbarui.";
            } elseif ($_GET['status'] == 'hapus') {
                echo "Data lokasi berhasil dihapus.";
            } elseif ($_GET['status'] == 'kosong') {
                echo "Nama, alamat, latitude, dan longitude wajib diisi.";
            } elseif ($_GET['status'] == 'gagal') {
                echo "Data lokasi gagal diproses.";
            }
            ?>
        </div>

    <?php endif; ?>

    <?php if ($tampilkanForm): ?>

    <!-- FORM TAMBAH / EDIT -->
    <section class="content-card mb-4">

        <div class="section-header">
            <div>
                <h4>
                    <?= $dataEdit ? "Edit Data Lokasi" : "Tambah Data Lokasi"; ?>
                </h4>
                <p>Isi informasi lokasi tempat wisata.</p>
            </div>
        </div>

        <form action="lokasi.php" method="POST">

            <?php if ($dataEdit): ?>
                <input type="hidden" name="id"
                    value="<?= $dataEdit['id']; ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Nama Tempat</label>
                <input type="text" name="nama"
                    class="form-control"
                    value="<?= htmlspecialchars($dataEdit['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                    class="form-control"
                    rows="2"
                    required><?= htmlspecialchars($dataEdit['alamat'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Latitude</label>
                <input type="number" name="latitude"
                    class="form-control"
                    step="any"
                    placeholder="Contoh: -6.9175000"
                    value="<?= htmlspecialchars($dataEdit['latitude'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Longitude</label>
                <input type="number" name="longitude"
                    class="form-control"
                    step="any"
                    placeholder="Contoh: 107.6191000"
                    value="<?= htmlspecialchars($dataEdit['longitude'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                    class="form-control"
                    rows="4"><?= htmlspecialchars($dataEdit['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Urutan</label>
                <input type="number" name="urutan"
                    class="form-control"
                    value="<?= htmlspecialchars($dataEdit['urutan'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <?php if ($dataEdit): ?>

                <button type="submit" name="edit"
                    class="btn btn-primary">
                    Simpan Perubahan
                </button>

            <?php else: ?>

                <button type="submit" name="tambah"
                    class="btn btn-primary">
                    Simpan Data
                </button>

            <?php endif; ?>

            <a href="lokasi.php" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </section>

    <?php else: ?>

    <!-- RINGKASAN -->
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="content-card">
                <h6>Total Lokasi</h6>
                <h3><?= $jumlahLokasi; ?></h3>
                <p>Jumlah titik lokasi yang tersimpan.</p>
            </div>
        </div>

    </div>

    <!-- TABEL DATA LOKASI -->
    <section class="content-card">

        <div class="section-header">
            <div>
                <h4>Daftar Lokasi</h4>
                <p>Lokasi tempat wisata yang tercatat.</p>
            </div>

            <a href="lokasi.php?tambah=1"
                class="btn btn-primary">
                + Tambah Lokasi
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tempat</th>
                        <th>Alamat</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php if (mysqli_num_rows($query) > 0): ?>

                        <?php while ($data = mysqli_fetch_assoc($query)): ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td class="nama-wisata">
                                    <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['alamat'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['latitude'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['longitude'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['urutan'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <div class="aksi">

                                        <a href="lokasi.php?edit=<?= $data['id']; ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="lokasi.php"
                                            method="POST"
                                            onsubmit="return confirm('Hapus lokasi ini?')">

                                            <input type="hidden" name="id"
                                                value="<?= $data['id']; ?>">

                                            <button type="submit"
                                                name="hapus"
                                                class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Belum ada data lokasi.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <?php endif; ?>

</main>

<!-- FOOTER -->
<footer>
    <h3>📍 Jelajah Bandung</h3>
    <p>Jelajah Wisata Sekitar PT INTI Bandung</p>
    <div class="footer-line"></div>
    <p>© 2026 Jelajah Bandung</p>
</footer>

<script src="../Asset/js/bootstrap.bundle.min.js"></script>

</body>
</html>
