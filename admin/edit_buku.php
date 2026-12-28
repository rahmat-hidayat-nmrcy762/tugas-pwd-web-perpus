<?php
require __DIR__ . "/cek_admin.php";
/** @var mysqli $koneksi */
$opsi_kategori = mysqli_query($koneksi, "SELECT DISTINCT kategori FROM buku ORDER BY kategori");

$kode  = $_GET["kode"] ?? "";
$pesan = "";

// Ambil data buku
$s = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE kode_buku = ?");
mysqli_stmt_bind_param($s, "s", $kode);
mysqli_stmt_execute($s);
$b = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$b) {
    http_response_code(404);
    die("Buku tidak ditemukan.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) {
        $pesan = "Sesi formulir tidak valid. Silakan coba lagi.";
    } else {
        $judul     = trim($_POST["judul"] ?? "");
        $penulis   = trim($_POST["penulis"] ?? "");
        $penerbit  = trim($_POST["penerbit"] ?? "");
        $tahun     = trim($_POST["tahun"] ?? "");
        $kategori  = trim($_POST["kategori"] ?? "") ?: "Umum";
        $deskripsi = trim($_POST["deskripsi"] ?? "");
        $stok      = max(0, (int) ($_POST["stok"] ?? 0));

        $gambar_baru = "";
        $galat       = "";

        // Sampul baru bersifat opsional
        if (isset($_FILES["sampul"]) && $_FILES["sampul"]["error"] != UPLOAD_ERR_NO_FILE) {
            $upload = safe_upload_cover($_FILES["sampul"], $kode, __DIR__ . "/../assets/gambar");
            if (!$upload["ok"]) {
                $galat = $upload["error"];
            } else {
                $gambar_baru = $upload["filename"];
            }
        }

        if ($galat != "") {
            $pesan = $galat;
        } else {
            $gambar_pakai = $gambar_baru != "" ? $gambar_baru : $b["gambar"];

            $u = mysqli_prepare(
                $koneksi,
                "UPDATE buku SET judul = ?, penulis = ?, penerbit = ?, tahun = ?,
                 stok = ?, gambar = ?, deskripsi = ?, kategori = ? WHERE kode_buku = ?"
            );
            mysqli_stmt_bind_param(
                $u,
                "ssssissss",
                $judul,
                $penulis,
                $penerbit,
                $tahun,
                $stok,
                $gambar_pakai,
                $deskripsi,
                $kategori,
                $kode
            );

            if (mysqli_stmt_execute($u)) {
                if ($gambar_baru != "" && $b["gambar"] != "") {
                    $lama = __DIR__ . "/../assets/gambar/" . basename($b["gambar"]);
                    if (is_file($lama)) {
                        unlink($lama);
                    }
                }
                header("Location: buku.php");
                exit;
            }
            $pesan = "Gagal menyimpan perubahan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Buku | WASTU LIBRARY</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=7">
</head>

<body>
    <?php include __DIR__ . "/menu.php"; ?>
    <main class="isi-admin">
        <h2>Ubah Buku <?php echo htmlspecialchars($b["kode_buku"]); ?></h2>

        <div class="form-box">
            <?php if ($pesan != "") echo "<p class='pesan'>" . htmlspecialchars($pesan) . "</p>"; ?>

            <form method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <label>Sampul Saat Ini</label>
                <img src="../assets/gambar/<?php echo htmlspecialchars($b["gambar"]); ?>"
                    alt="Sampul"
                    style="display:block; max-width:140px; margin-bottom:16px; border-radius:8px;"
                    onerror="this.style.display='none'">

                <label>Ganti Sampul (kosongkan kalau tidak diganti)</label>
                <input type="file" name="sampul" accept="image/jpeg,image/png,image/webp">

                <label>Judul</label>
                <input type="text" name="judul" value="<?php echo htmlspecialchars($b["judul"]); ?>" required>

                <label>Penulis</label>
                <input type="text" name="penulis" value="<?php echo htmlspecialchars($b["penulis"]); ?>" required>

                <label>Kategori</label>
                <input type="text" name="kategori" list="daftar-kategori"
                    value="<?php echo htmlspecialchars($b["kategori"]); ?>" required>
                <datalist id="daftar-kategori">
                    <?php while ($o = mysqli_fetch_assoc($opsi_kategori)) { ?>
                        <option value="<?php echo htmlspecialchars($o["kategori"]); ?>">
                    <?php } ?>
                </datalist>

                <label>Penerbit</label>
                <input type="text" name="penerbit" value="<?php echo htmlspecialchars($b["penerbit"]); ?>">

                <label>Tahun</label>
                <input type="text" name="tahun" value="<?php echo htmlspecialchars($b["tahun"]); ?>">

                <label>Stok</label>
                <input type="number" name="stok" min="0" value="<?php echo (int) $b["stok"]; ?>" required>

                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="5"><?php echo htmlspecialchars($b["deskripsi"]); ?></textarea>

                <button type="submit">Simpan</button>
            </form>
            <a href="buku.php">Batal</a>
        </div>
    </main>
</body>

</html>
