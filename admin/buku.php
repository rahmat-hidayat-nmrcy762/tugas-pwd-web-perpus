<?php
require __DIR__ . "/cek_admin.php";
/** @var mysqli $koneksi */
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) {
        $pesan = "Sesi formulir tidak valid. Silakan coba lagi.";
    } else {
        $s = mysqli_prepare($koneksi, "DELETE FROM buku WHERE kode_buku = ?");
        mysqli_stmt_bind_param($s, "s", $_POST["kode"]);
        $pesan = mysqli_stmt_execute($s) ? "Buku dihapus." : "Buku punya riwayat peminjaman, tidak bisa dihapus.";
    }
}
$daftar = mysqli_query($koneksi, "SELECT kode_buku, judul, stok FROM buku ORDER BY kode_buku");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku | WASTU LIBRARY</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=6">
</head>

<body>
    <?php include __DIR__ . "/menu.php"; ?>
    <main class="isi-admin">
        <h2>Kelola Buku</h2>
        <?php if ($pesan != "") echo "<p class='pesan'>" . e($pesan) . "</p>"; ?>
        <div class="riwayat">
            <table>
                <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($b = mysqli_fetch_assoc($daftar)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b["kode_buku"]); ?></td>
                        <td><?php echo htmlspecialchars($b["judul"]); ?></td>
                        <td><?php echo (int) $b["stok"]; ?></td>
                        <td>
                            <a href="edit_buku.php?kode=<?php echo urlencode($b["kode_buku"]); ?>">Ubah</a>
                            <form method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="kode" value="<?php echo htmlspecialchars($b["kode_buku"]); ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>

</html>
