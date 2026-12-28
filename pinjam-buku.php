<?php
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/config/helpers.php";
date_default_timezone_set("Asia/Jakarta");

if (!isset($_SESSION["anggota_id"])) {
    header("Location: login.php");
    exit;
}

$kode     = $_GET["kode"] ?? "";
$hari_ini = date("Y-m-d");
$pesan    = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) {
        $pesan = "Sesi formulir tidak valid. Silakan coba lagi.";
    } else {
        $tgl_pinjam  = $_POST["tanggal_pinjam"];
        $tgl_kembali = $_POST["tanggal_kembali"];

        if ($tgl_pinjam < $hari_ini || $tgl_kembali < $tgl_pinjam) {
            $pesan = "Tanggal tidak sesuai.";
        } else {
            mysqli_begin_transaction($koneksi);

            // Kurangi stok jika masih tersedia
            $s1 = mysqli_prepare(
                $koneksi,
                "UPDATE buku SET stok = stok - 1 WHERE kode_buku = ? AND stok > 0"
            );
            mysqli_stmt_bind_param($s1, "s", $kode);
            mysqli_stmt_execute($s1);
            $ok = mysqli_stmt_affected_rows($s1) == 1;

            $id_pinjam = 0;

            if ($ok) {
                $s2 = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO peminjaman
                     (anggota_id, kode_buku, tanggal_pinjam, tanggal_kembali, status)
                     VALUES (?, ?, ?, ?, 'Dipinjam')"
                );
                mysqli_stmt_bind_param(
                    $s2,
                    "isss",
                    $_SESSION["anggota_id"],
                    $kode,
                    $tgl_pinjam,
                    $tgl_kembali
                );
                $ok = mysqli_stmt_execute($s2);

                if ($ok) {
                    $id_pinjam = mysqli_stmt_insert_id($s2);
                }
            }

            if ($ok && $id_pinjam > 0) {
                mysqli_commit($koneksi);
                header("Location: bukti.php?id=" . $id_pinjam);
                exit;
            }

            mysqli_rollback($koneksi);
            $pesan = "Peminjaman gagal atau stok habis.";
        }
    }
}

// Ambil data buku
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT judul, stok FROM buku WHERE kode_buku = ?"
);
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
    <title>Pinjam Buku | WASTU LIBRARY</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body class="halaman-login" style="display:flex; align-items:center; justify-content:center; padding:24px;">
    <div class="form-box">
        <h2>Pinjam Buku</h2>
        <?php if ($pesan != "") echo "<p class='pesan'>" . e($pesan) . "</p>"; ?>
        <p><?php echo htmlspecialchars($buku["judul"]); ?> (stok: <?php echo (int) $buku["stok"]; ?>)</p><br>
        <form method="POST">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label for="tanggal_pinjam">Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                    value="<?php echo $hari_ini; ?>" min="<?php echo $hari_ini; ?>" required
                    style="width:100%; padding:10px 12px; border:1px solid #d5ccb8; border-radius:8px;">
            </div>
            <div class="field">
                <label for="tanggal_kembali">Tanggal Kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                    min="<?php echo $hari_ini; ?>" required
                    style="width:100%; padding:10px 12px; border:1px solid #d5ccb8; border-radius:8px;">
            </div>
            <button type="submit" class="btn-submit">Pinjam</button>
        </form>
        <p class="tautan-bawah">
            <a href="riwayat.php">Lihat Riwayat</a> |
            <a href="index.php">Beranda</a>
        </p>
    </div>
</body>

</html>
