<?php
include "auth.php";
include "../koneksi.php";

// ======================================
// PROSES TAMBAH DATA
// ======================================
if (isset($_POST['tambah'])) {

    $tahun = trim($_POST['tahun']);
    $ikon = trim($_POST['ikon']);
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $urutan = $_POST['urutan'] === '' ? 0 : (int) $_POST['urutan'];

    if ($tahun === '' || $judul === '' || $deskripsi === '') {
        header("Location: sejarah.php?status=kosong");
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        INSERT INTO sejarah
        (tahun, ikon, judul, deskripsi, urutan)
        VALUES (?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt, "ssssi",
        $tahun, $ikon, $judul, $deskripsi, $urutan
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: sejarah.php?status=tambah");
        exit;
    }

    header("Location: sejarah.php?status=gagal");
    exit;
}

// ======================================
// PROSES EDIT DATA
// ======================================
if (isset($_POST['edit'])) {

    $id = (int) $_POST['id'];
    $tahun = trim($_POST['tahun']);
    $ikon = trim($_POST['ikon']);
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $urutan = $_POST['urutan'] === '' ? 0 : (int) $_POST['urutan'];

    if ($tahun === '' || $judul === '' || $deskripsi === '') {
        header("Location: sejarah.php?status=kosong");
        exit;
    }

    $stmt = mysqli_prepare($conn, "
        UPDATE sejarah SET
            tahun = ?,
            ikon = ?,
            judul = ?,
            deskripsi = ?,
            urutan = ?
        WHERE id = ?
    ");

    mysqli_stmt_bind_param(
        $stmt, "ssssii",
        $tahun, $ikon, $judul, $deskripsi, $urutan, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: sejarah.php?status=edit");
        exit;
    }

    header("Location: sejarah.php?status=gagal");
    exit;
}

// ======================================
// PROSES HAPUS DATA
// ======================================
if (isset($_POST['hapus'])) {

    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "
        DELETE FROM sejarah WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: sejarah.php?status=hapus");
        exit;
    }

    header("Location: sejarah.php?status=gagal");
    exit;
}

// ======================================
// MENGAMBIL DATA UNTUK FORM EDIT
// ======================================
$dataEdit = null;

if (isset($_GET['edit'])) {

    $idEdit = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn, "
        SELECT * FROM sejarah WHERE id = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $idEdit);
    mysqli_stmt_execute($stmt);

    $hasilEdit = mysqli_stmt_get_result($stmt);
    $dataEdit = mysqli_fetch_assoc($hasilEdit);

    if (!$dataEdit) {
        header("Location: sejarah.php");
        exit;
    }
}

// ======================================
// MENENTUKAN TAMPILAN
// ======================================
$tampilkanForm = $dataEdit || isset($_GET['tambah']);

// ======================================
// MENGAMBIL DATA SEJARAH
// ======================================
$queryJumlah = mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM sejarah
");

$jumlahSejarah = mysqli_fetch_assoc($queryJumlah)['total'];

$query = mysqli_query($conn, "
    SELECT * FROM sejarah
    ORDER BY urutan ASC, id ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Sejarah</title>

    <link href="../Asset/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_admin.css">
</head>

<body>

<!-- NAVBAR -->
<header>
    <div class="logo">📍 Jelajah Bandung</div>

    <nav>
        <a href="beranda.php">Beranda</a>
        <a href="sejarah.php" class="active">Sejarah</a>
        <a href="wisata.php">Data Wisata</a>
        <a href="rekomendasi.php">Rekomendasi</a>
        <a href="lokasi.php">Lokasi</a>
        <a href="review.php">Ulasan</a>
        <a href="logout.php">Keluar</a>
    </nav>
</header>

<main class="main-content">

    <div class="topbar">
        <div>
            <h2>
                <?= $tampilkanForm
                    ? ($dataEdit ? "Edit Sejarah" : "Tambah Sejarah")
                    : "Data Sejarah"; ?>
            </h2>

            <p>
                <?= $tampilkanForm
                    ? "Atur informasi sejarah Kota Bandung."
                    : "Daftar informasi sejarah Kota Bandung."; ?>
            </p>
        </div>
    </div>

    <!-- PESAN -->
    <?php if (isset($_GET['status'])): ?>

        <div class="alert alert-info">
            <?php
            if ($_GET['status'] == 'tambah') {
                echo "Data sejarah berhasil ditambahkan.";
            } elseif ($_GET['status'] == 'edit') {
                echo "Data sejarah berhasil diperbarui.";
            } elseif ($_GET['status'] == 'hapus') {
                echo "Data sejarah berhasil dihapus.";
            } elseif ($_GET['status'] == 'kosong') {
                echo "Tahun, judul, dan deskripsi wajib diisi.";
            } elseif ($_GET['status'] == 'gagal') {
                echo "Data sejarah gagal diproses.";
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
                    <?= $dataEdit ? "Edit Data Sejarah" : "Tambah Data Sejarah"; ?>
                </h4>

                <p>
                    <?= $dataEdit
                        ? "Perbarui informasi sejarah Kota Bandung."
                        : "Isi informasi sejarah yang ingin ditambahkan."; ?>
                </p>
            </div>
        </div>

        <form action="sejarah.php" method="POST">

            <?php if ($dataEdit): ?>
                <input type="hidden" name="id"
                    value="<?= $dataEdit['id']; ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Tahun</label>

                <input type="text" name="tahun"
                    class="form-control"
                    placeholder="Contoh: 1810"
                    value="<?= htmlspecialchars($dataEdit['tahun'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ikon</label>

                <input type="text" name="ikon"
                    class="form-control"
                    placeholder="Contoh: 🏛️"
                    value="<?= htmlspecialchars($dataEdit['ikon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Sejarah</label>

                <input type="text" name="judul"
                    class="form-control"
                    placeholder="Masukkan judul sejarah"
                    value="<?= htmlspecialchars($dataEdit['judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea name="deskripsi"
                    class="form-control"
                    rows="5"
                    placeholder="Masukkan deskripsi sejarah..."
                    required><?= htmlspecialchars($dataEdit['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Urutan</label>

                <input type="number" name="urutan"
                    class="form-control"
                    placeholder="Contoh: 1"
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

            <a href="sejarah.php" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </section>

    <?php else: ?>

    <!-- RINGKASAN -->
    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="content-card">
                <h6>Total Sejarah</h6>
                <h3><?= $jumlahSejarah; ?></h3>
                <p>Total catatan sejarah.</p>
            </div>
        </div>

    </div>

    <!-- TABEL DATA SEJARAH -->
    <section class="content-card">

        <div class="section-header">
            <div>
                <h4>Daftar Sejarah</h4>
                <p>Informasi sejarah Kota Bandung.</p>
            </div>

            <a href="sejarah.php?tambah=1"
                class="btn btn-primary">
                + Tambah Data
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tahun</th>
                        <th>Ikon</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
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

                                <td>
                                    <?= htmlspecialchars($data['tahun'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['ikon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td class="nama-wisata">
                                    <?= htmlspecialchars($data['judul'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['deskripsi'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['urutan'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td>
                                    <div class="aksi">

                                        <a href="sejarah.php?edit=<?= $data['id']; ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="sejarah.php"
                                            method="POST"
                                            onsubmit="return confirm('Hapus data sejarah ini?')">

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
                                Belum ada data sejarah.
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
