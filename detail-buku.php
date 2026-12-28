<?php
session_start();
require "config/koneksi.php";

$kode = $_GET["kode"] ?? "";

$stmt = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE kode_buku = ?");
mysqli_stmt_bind_param($stmt, "s", $kode);
mysqli_stmt_execute($stmt);
$buku = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$buku) {
    http_response_code(404);
    die("Buku tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - WASTU LIBRARY</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/detail-buku.css">
    <link rel="stylesheet" href="assets/css/tema.css">
</head>

<body>
    <main class="detail-container">
        <p><a href="index.php">&larr; Kembali</a></p>

        <div class="detail-buku">
            <img src="assets/gambar/<?php echo htmlspecialchars($buku['gambar']); ?>"
                alt="<?php echo htmlspecialchars($buku['judul']); ?>"
                style="max-width: 260px; height: auto;">

            <div class="detail-info">
                <h2><?php echo htmlspecialchars($buku['judul']); ?></h2>
                <p><strong>Penulis:</strong> <?php echo htmlspecialchars($buku['penulis']); ?></p>
                <p><strong>Penerbit:</strong> <?php echo htmlspecialchars($buku['penerbit']); ?></p>
                <p><strong>Tahun:</strong> <?php echo htmlspecialchars($buku['tahun']); ?></p>
                <p><strong>Stok tersedia:</strong> <?php echo (int) $buku['stok']; ?> buku</p>
                <hr>
                <h3>Deskripsi Buku</h3>
                <p><?php echo htmlspecialchars($buku['deskripsi']); ?></p>

                <?php if ($buku['stok'] <= 0) { ?>
                    <p><strong>Stok habis.</strong></p>
                <?php } elseif (isset($_SESSION['anggota_id'])) { ?>
                    <a class="tombol-utama"
                        href="pinjam-buku.php?kode=<?php echo urlencode($buku['kode_buku']); ?>">Pinjam Buku</a>
                <?php } else { ?>
                    <a class="tombol-utama" href="login.php">Masuk untuk Meminjam</a>
                <?php } ?>
            </div>
        </div>
    </main>
</body>

</html>
