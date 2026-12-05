
<?php
include "koneksi.php";

// Mengambil data lokasi dari database
$queryLokasi = mysqli_query(
    $conn,
    "SELECT * FROM lokasi ORDER BY urutan ASC, id ASC"
);

if (!$queryLokasi) {
    die("Gagal mengambil data lokasi: " . mysqli_error($conn));
}

// Menyimpan data lokasi ke dalam array
$dataLokasi = [];

while ($row = mysqli_fetch_assoc($queryLokasi)) {
    $dataLokasi[] = [
        "nama" => $row["nama"],
        "alamat" => $row["alamat"],
        "lat" => (float) $row["latitude"],
        "lng" => (float) $row["longitude"],
        "deskripsi" => $row["deskripsi"]
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peta Wisata Bandung</title>

    <link href="Asset/css/bootstrap.min.css" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background-image:
                linear-gradient(rgba(243, 246, 250, 0.88), rgba(243, 246, 250, 0.88)),
                url("background.jpg");
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .judul {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        .judul h2 {
            color: #173B61;
            margin-bottom: 10px;
        }

        #map {
            width: 100%;
            height: 550px;
            border: 2px solid #173B61;
            border-radius: 10px;
        }

        .daftar {
            background: white;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
        }

        .daftar h3 {
            color: #173B61;
            margin-bottom: 15px;
        }

        #daftarLokasi {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .tombol-lokasi {
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #173B61;
            color: white;
            cursor: pointer;
            text-align: left;
            font-size: 14px;
            transition: 0.3s;
        }

        .tombol-lokasi:hover {
            background: #274f79;
        }

        .tombol-lokasi.aktif {
            background: #d5e5f3;
            color: #173B61;
        }

        @media (max-width: 768px) {
            #daftarLokasi {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 575px) {
            #daftarLokasi {
                grid-template-columns: 1fr;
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
            <a href="sejarah.php">Sejarah</a>
            <a href="data_wisata.php">Data Wisata</a>
            <a href="rekomendasi.php">Rekomendasi</a>
            <a href="lokasi.php" class="active">Lokasi</a>
            <a href="review.php">Review</a>
            <a href="admin/login.php">Admin</a>
        </nav>
    </header>

    <div class="container">

        <div class="judul">
            <h2 class="fw-bold">Lokasi Wisata Bandung</h2>
            <p>
                Klik salah satu marker pada peta atau pilih
                daftar tempat wisata untuk melihat lokasinya.
            </p>
        </div>

        <!-- Tampilan Peta -->
        <div id="map"></div>

        <!-- Daftar Lokasi -->
        <div class="daftar">
            <h3>Daftar Tempat Wisata</h3>
            <div id="daftarLokasi"></div>
        </div>

    </div>

    <!-- FOOTER -->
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

    <!-- Leaflet JavaScript -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // Data lokasi dari database PHP
        var lokasiWisata = <?= json_encode(
            $dataLokasi,
            JSON_UNESCAPED_UNICODE |
            JSON_HEX_TAG |
            JSON_HEX_APOS |
            JSON_HEX_QUOT |
            JSON_HEX_AMP
        ); ?>;

        // Membuat peta Kota Bandung
        var map = L.map('map').setView([-6.9175, 107.6191], 13);

        // Tampilan peta Esri
        L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}',
            {
                attribution: 'Tiles &copy; <a href="https://www.esri.com/">Esri</a>'
            }
        ).addTo(map);

        // Menyimpan marker
        var markers = [];

        // Mengambil daftar lokasi
        var daftar = document.getElementById("daftarLokasi");

        // Mengamankan teks sebelum dimasukkan ke HTML popup
        function escapeHTML(teks) {
            return String(teks ?? '').replace(/[&<>"']/g, function(karakter) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[karakter];
            });
        }

        // Memeriksa apakah data lokasi tersedia
        if (lokasiWisata.length > 0) {

            // Membuat marker dan tombol dari database
            lokasiWisata.forEach(function(lokasi, index) {

                var marker = L.marker([
                    lokasi.lat,
                    lokasi.lng
                ]).addTo(map);

                // Link petunjuk arah Google Maps
                var tujuan = lokasi.alamat
                    ? lokasi.alamat + ", Bandung, Indonesia"
                    : lokasi.nama + ", Bandung, Indonesia";

                var linkMaps =
                    "https://www.google.com/maps/dir/?api=1&destination=" +
                    encodeURIComponent(tujuan);

                // Popup informasi lokasi
                marker.bindPopup(`
                    <div style="width:200px">
                        <h3>${escapeHTML(lokasi.nama)}</h3>
                        <p>${escapeHTML(lokasi.deskripsi)}</p>
                        <p>${escapeHTML(lokasi.alamat)}</p>
                        <a href="${linkMaps}"
                           target="_blank"
                           rel="noopener noreferrer">
                           Petunjuk Arah Google Maps
                        </a>
                    </div>
                `);

                // Marker bisa diklik
                marker.on("click", function() {
                    pilihLokasi(index);
                });

                markers.push(marker);

                // Membuat tombol lokasi
                var tombol = document.createElement("button");

                tombol.className = "tombol-lokasi";
                tombol.textContent = "📍 " + lokasi.nama;

                tombol.onclick = function() {
                    pilihLokasi(index);
                };

                daftar.appendChild(tombol);
            });

        } else {

            daftar.innerHTML =
                "<p>Belum ada data lokasi wisata yang ditambahkan.</p>";

        }

        // Fungsi memilih lokasi
        function pilihLokasi(index) {

            var lokasi = lokasiWisata[index];

            // Mengarahkan peta ke lokasi
            map.flyTo(
                [lokasi.lat, lokasi.lng],
                17,
                {
                    animate: true,
                    duration: 1.5
                }
            );

            // Membuka popup lokasi
            markers[index].openPopup();

            // Mengubah tombol aktif
            var semuaTombol =
                document.querySelectorAll(".tombol-lokasi");

            semuaTombol.forEach(function(tombol) {
                tombol.classList.remove("aktif");
            });

            semuaTombol[index].classList.add("aktif");
        }
    </script>

</body>
</html>
