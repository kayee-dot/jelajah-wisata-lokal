<?php
include "auth.php";
include "../koneksi.php";

// ======================================
// PROSES TAMBAH DATA
// ======================================
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);
    $tahun = $_POST['tahun_didirikan'] === '' ? null : (int) $_POST['tahun_didirikan'];
    $harga = trim($_POST['harga_tiket']);
    $lokasi = trim($_POST['lokasi']);

    if ($nama === '' || $kategori === '') {
        header("Location: wisata.php?status=kosong");
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        INSERT INTO wisata
        (nama, kategori, tahun_didirikan, harga_tiket, lokasi)
        VALUES (?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param($stmt, "ssiss", $nama, $kategori, $tahun, $harga, $lokasi);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: wisata.php?status=tambah");
        exit;
    }
}

// ======================================
// PROSES EDIT DATA
// ======================================
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);
    $tahun = $_POST['tahun_didirikan'] === '' ? null : (int) $_POST['tahun_didirikan'];
    $harga = trim($_POST['harga_tiket']);
    $lokasi = trim($_POST['lokasi']);

    if ($nama === '' || $kategori === '') {
        header("Location: wisata.php?status=kosong");
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        UPDATE wisata SET
            nama = ?,
            kategori = ?,
            tahun_didirikan = ?,
            harga_tiket = ?,
            lokasi = ?
        WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "ssissi", $nama, $kategori, $tahun, $harga, $lokasi, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: wisata.php?status=edit");
        exit;
    }
}

// ======================================
// PROSES HAPUS DATA
// ======================================
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "
        DELETE FROM wisata WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: wisata.php?status=hapus");
        exit;
    } else {
        header("Location: wisata.php?status=gagal_hapus");
        exit;
    }
}

// ======================================
// MENGAMBIL DATA UNTUK FORM EDIT
// ======================================
$dataEdit = null;

if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn, "
        SELECT * FROM wisata WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $idEdit);
    mysqli_stmt_execute($stmt);

    $hasilEdit = mysqli_stmt_get_result($stmt);
    $dataEdit = mysqli_fetch_assoc($hasilEdit);

    if (!$dataEdit) {
        header("Location: wisata.php");
        exit;
    }
}

// ======================================
// MENENTUKAN TAMPILAN
// ======================================
$tampilkanForm = $dataEdit || isset($_GET['tambah']);

// ======================================
// MENGAMBIL DATA WISATA
// ======================================
$queryJumlah = mysqli_query($conn, "SELECT COUNT(*) AS total FROM wisata");
$jumlahWisata = mysqli_fetch_assoc($queryJumlah)['total'];

$queryKategori = mysqli_query($conn, "SELECT COUNT(DISTINCT kategori) AS total FROM wisata");
$jumlahKategori = mysqli_fetch_assoc($queryKategori)['total'];

$query = mysqli_query($conn, "SELECT * FROM wisata ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Wisata</title>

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
        <a href="wisata.php" class="active">Data Wisata</a>
        <a href="rekomendasi.php">Rekomendasi</a>
        <a href="lokasi.php">Lokasi</a>
        <a href="review.php">Ulasan</a>
        <a href="logout.php">Keluar</a>
    </nav>
</header>

<main class="main-content">

    <div class="topbar">
        <div>
            <h2><?= $tampilkanForm ? ($dataEdit ? "Edit Data Wisata" : "Tambah Data Wisata") : "Data Wisata"; ?></h2>
            <p><?= $tampilkanForm ? "Lengkapi informasi tempat wisata." : "Atur daftar tempat wisata di Kota Bandung."; ?></p>
        </div>
    </div>

    <!-- PESAN -->
    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-info">
            <?php
            if ($_GET['status'] == 'tambah') {
                echo "Data wisata berhasil ditambahkan.";
            } elseif ($_GET['status'] == 'edit') {
                echo "Data wisata berhasil diperbarui.";
            } elseif ($_GET['status'] == 'hapus') {
                echo "Data wisata berhasil dihapus.";
            } elseif ($_GET['status'] == 'kosong') {
                echo "Nama tempat wisata dan kategori wajib diisi.";
            } elseif ($_GET['status'] == 'gagal_hapus') {
                echo "Data wisata tidak bisa dihapus karena masih digunakan oleh data lain.";
            }
            ?>
        </div>
    <?php endif; ?>

    <?php if ($tampilkanForm): ?>

    <!-- FORM TAMBAH / EDIT -->
    <section class="content-card mb-4">

        <div class="section-header">
            <div>
                <h4><?= $dataEdit ? "Edit Data Wisata" : "Tambah Data Wisata"; ?></h4>
                <p>
                    <?= $dataEdit
                        ? "Ubah informasi tempat wisata."
                        : "Isi data tempat wisata."; ?>
                </p>
            </div>
        </div>

        <form action="wisata.php" method="POST">

            <?php if ($dataEdit): ?>
                <input type="hidden" name="id" value="<?= $dataEdit['id']; ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Nama Wisata</label>
                <input type="text" name="nama" class="form-control"
                    value="<?= htmlspecialchars($dataEdit['nama'] ?? ''); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control"
                    value="<?= htmlspecialchars($dataEdit['kategori'] ?? ''); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Didirikan</label>
                <input type="number" name="tahun_didirikan" class="form-control"
                    value="<?= htmlspecialchars($dataEdit['tahun_didirikan'] ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Tiket</label>
                <input type="text" name="harga_tiket" class="form-control"
                    value="<?= htmlspecialchars($dataEdit['harga_tiket'] ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control"
                    value="<?= htmlspecialchars($dataEdit['lokasi'] ?? ''); ?>">
            </div>

            <?php if ($dataEdit): ?>
                <button type="submit" name="edit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            <?php else: ?>
                <button type="submit" name="tambah" class="btn btn-primary">
                    Simpan Data
                </button>
            <?php endif; ?>

            <a href="wisata.php" class="btn btn-secondary">Batal</a>

        </form>

    </section>

    <?php else: ?>

    <!-- RINGKASAN -->
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="content-card">
                <h6>Total Wisata</h6>
                <h3><?= $jumlahWisata; ?></h3>
                <p>Jumlah tempat wisata yang tersimpan.</p>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="content-card">
                <h6>Total Kategori</h6>
                <h3><?= $jumlahKategori; ?></h3>
                <p>Jumlah kategori yang tercatat.</p>
            </div>
        </div>

    </div>

    <!-- TABEL DATA WISATA -->
    <section class="content-card">

        <div class="section-header">
            <div>
                <h4>Daftar Tempat Wisata</h4>
                <p>Tempat wisata di Kota Bandung.</p>
            </div>

            <a href="wisata.php?tambah=1" class="btn btn-primary">
                + Tambah Wisata
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Wisata</th>
                        <th>Kategori</th>
                        <th>Tahun Berdiri</th>
                        <th>Harga Tiket</th>
                        <th>Lokasi</th>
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
                                    <?= htmlspecialchars($data['nama']); ?>
                                </td>

                                <td>
                                    <span class="kategori">
                                        <?= htmlspecialchars($data['kategori']); ?>
                                    </span>
                                </td>

                                <td><?= htmlspecialchars($data['tahun_didirikan'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($data['harga_tiket'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($data['lokasi'] ?? '-'); ?></td>

                                <td>
                                    <div class="aksi">

                                        <a href="wisata.php?edit=<?= $data['id']; ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="wisata.php" method="POST"
                                            onsubmit="return confirm('Hapus data wisata ini?')">

                                            <input type="hidden" name="id" value="<?= $data['id']; ?>">

                                            <button type="submit" name="hapus"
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
                                Belum ada data wisata.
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
