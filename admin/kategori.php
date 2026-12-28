<?php
require __DIR__ . "/cek_admin.php";
/** @var mysqli $koneksi */

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) {
        $pesan = "Sesi formulir tidak valid. Silakan coba lagi.";
    } else {
        $lama = trim($_POST["kategori_lama"] ?? "");
        $baru = trim($_POST["kategori_baru"] ?? "");
        if ($lama !== "" && $baru !== "" && $lama !== $baru) {
            $s = mysqli_prepare($koneksi, "UPDATE buku SET kategori = ? WHERE kategori = ?");
            mysqli_stmt_bind_param($s, "ss", $baru, $lama);
            $pesan = mysqli_stmt_execute($s)
                ? "Kategori '$lama' diubah menjadi '$baru'."
                : "Gagal mengubah kategori.";
        }
    }
}

$daftar = mysqli_query(
    $koneksi,
    "SELECT kategori, COUNT(*) AS jumlah_judul, COALESCE(SUM(stok), 0) AS total_stok
     FROM buku GROUP BY kategori ORDER BY kategori"
);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Buku | WASTU LIBRARY</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=7">
</head>

<body>
    <?php include __DIR__ . "/menu.php"; ?>
    <main class="isi-admin">
        <h2>Kategori Buku</h2>
        <?php if ($pesan != "") echo "<p class='pesan'>" . e($pesan) . "</p>"; ?>
        <div class="riwayat">
            <table>
                <tr>
                    <th>Kategori</th>
                    <th>Jumlah Judul</th>
                    <th>Total Stok</th>
                    <th>Ubah Nama</th>
                </tr>
                <?php while ($k = mysqli_fetch_assoc($daftar)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($k["kategori"]); ?></td>
                        <td><?php echo (int) $k["jumlah_judul"]; ?></td>
                        <td><?php echo (int) $k["total_stok"]; ?></td>
                        <td>
                            <form method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="kategori_lama" value="<?php echo htmlspecialchars($k["kategori"]); ?>">
                                <input type="text" name="kategori_baru" value="<?php echo htmlspecialchars($k["kategori"]); ?>" required
                                    style="padding:6px 10px; border:1px solid #cfc6b2; margin-right:6px;">
                                <button type="submit">Simpan</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>

</html>
