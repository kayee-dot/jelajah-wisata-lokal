<?php
include "auth.php";
include "../koneksi.php";

function e($data) {
    return htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8');
}

// TAMBAH DATA
if (isset($_POST['tambah'])) {
    $judul = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $tombol_teks = mysqli_real_escape_string($conn, trim($_POST['tombol_teks']));
    $tombol_link = mysqli_real_escape_string($conn, trim($_POST['tombol_link']));

    mysqli_query($conn, "INSERT INTO kotak_beranda
        (judul, tombol_teks, tombol_link)
        VALUES ('$judul', '$tombol_teks', '$tombol_link')");

    header("Location: beranda.php");
    exit;
}

// EDIT DATA
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $judul = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $tombol_teks = mysqli_real_escape_string($conn, trim($_POST['tombol_teks']));
    $tombol_link = mysqli_real_escape_string($conn, trim($_POST['tombol_link']));

    mysqli_query($conn, "UPDATE kotak_beranda SET
        judul='$judul',
        tombol_teks='$tombol_teks',
        tombol_link='$tombol_link'
        WHERE id=$id");

    header("Location: beranda.php");
    exit;
}

// HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM kotak_beranda WHERE id=$id");

    header("Location: beranda.php");
    exit;
}

// DATA EDIT
$dataEdit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $queryEdit = mysqli_query($conn, "SELECT * FROM kotak_beranda WHERE id=$id");
    $dataEdit = mysqli_fetch_assoc($queryEdit);
}

// FORM TAMBAH
$tambahAktif = isset($_GET['tambah']);

// TAMPILKAN DATA
$query = mysqli_query($conn, "SELECT * FROM kotak_beranda ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Konten Beranda</title>

    <link rel="stylesheet" href="style_admin.css">

    <style>
        
        /* FORM DAN TABEL */
        .form-container,
        .table-container {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
        }

        .form-container h3,
        .table-container h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #102D50;
            font-size: 20px;
        }

        /* FORM */
        .form-container form {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .form-container label {
            font-weight: 600;
            color: #20332b;
            margin-top: 5px;
        }

        .form-container input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #d5ddd8;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-container input:focus {
            outline: none;
            border-color: #087bff;
            box-shadow: 0 0 0 2px rgba(8, 123, 255, 0.12);
        }

        /* TOMBOL */
        .form-container button {
            width: fit-content;
            padding: 11px 20px;
            margin-top: 12px;
            border: none;
            border-radius: 6px;
            background: #087bff;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .form-container button:hover {
            background: #102D50;
        }

        .form-container a {
            color: #68786f;
            text-decoration: none;
            font-weight: 600;
            width: fit-content;
        }

        .form-container a:hover {
            color: #087bff;
        }

        /* TABEL */
        .table-container {
            overflow-x: auto;
        }

        .table-container table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .table-container th {
            background: #102D50;
            color: white;
            padding: 13px;
            text-align: left;
        }

        .table-container td {
            padding: 13px;
            border-bottom: 1px solid #e5ebe7;
            color: #20332b;
        }

        .table-container tr:hover {
            background: #f0f6ff;
        }

        .table-container td a {
            color: #087bff;
            font-weight: 600;
            text-decoration: none;
        }

        .table-container td a:hover {
            text-decoration: underline;
        }

        /* TOMBOL TAMBAH */
        .btn-tambah {
            display: inline-block;
            background: #087bff;
            color: white;
            padding: 11px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .btn-tambah:hover {
            background: #102D50;
        }

        /* TAMPILAN HP */
        @media (max-width: 768px) {
            .form-container,
            .table-container {
                padding: 18px;
            }

            .topbar h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">📍 Jelajah Bandung</div>

    <nav>
        <a href="beranda.php" class="active">Beranda</a>
        <a href="sejarah.php">Sejarah</a>
        <a href="wisata.php">Data Wisata</a>
        <a href="rekomendasi.php">Rekomendasi</a>
        <a href="lokasi.php">Lokasi</a>
        <a href="review.php">Ulasan</a>
        <a href="logout.php">Keluar</a>
    </nav>
</header>

<main class="main-content">

    <div class="topbar">
        <h2>Kelola Konten Beranda</h2>
        <p>Atur judul dan tombol yang tampil di halaman utama.</p>
    </div>

    <!-- FORM EDIT -->
    <?php if (isset($_GET['edit']) && $dataEdit): ?>

        <section class="form-container">

            <h3>Ubah Konten Beranda</h3>

            <form method="POST">

                <input type="hidden" name="id"
                    value="<?= e($dataEdit['id']); ?>">

                <label>Judul</label>
                <input type="text" name="judul" required
                    value="<?= e($dataEdit['judul']); ?>">

                <label>Teks Tombol</label>
                <input type="text" name="tombol_teks" required
                    value="<?= e($dataEdit['tombol_teks']); ?>">

                <label>Tautan Tombol</label>
                <input type="text" name="tombol_link" required
                    value="<?= e($dataEdit['tombol_link']); ?>">

                <button type="submit" name="edit">
                    Simpan Perubahan
                </button>

                <a href="beranda.php">Batal</a>

            </form>

        </section>

    <!-- FORM TAMBAH -->
    <?php elseif ($tambahAktif): ?>

        <section class="form-container">

            <h3>Tambah Konten Beranda</h3>

            <form method="POST">

                <label>Judul</label>
                <input type="text" name="judul" required>

                <label>Teks Tombol</label>
                <input type="text" name="tombol_teks" required>

                <label>Tautan Tombol</label>
                <input type="text" name="tombol_link" required>

                <button type="submit" name="tambah">
                    Tambah Konten
                </button>

                <a href="beranda.php">Batal</a>

            </form>

        </section>

    <?php else: ?>

        <!-- TOMBOL TAMBAH DATA -->
        <a href="beranda.php?tambah=1" class="btn-tambah">
            + Tambah Data
        </a>

    <?php endif; ?>

    <?php if (!((isset($_GET['edit']) && $dataEdit) || $tambahAktif)): ?>
        <!-- TABEL DATA -->
        <section class="table-container">

            <h3>Konten Beranda</h3>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Teks Tombol</th>
                        <th>Tautan Tombol</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= e($data['judul']); ?></td>
                            <td><?= e($data['tombol_teks']); ?></td>
                            <td><?= e($data['tombol_link']); ?></td>
                            <td>
                                <a href="beranda.php?edit=<?= $data['id']; ?>">Edit</a>
                                |
                                <a href="beranda.php?hapus=<?= $data['id']; ?>"
                                   onclick="return confirm('Hapus konten ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                </tbody>
            </table>

        </section>
    <?php endif; ?>

</main>

</body>
</html>
