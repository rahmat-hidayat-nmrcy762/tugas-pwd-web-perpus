<?php
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/config/helpers.php";
date_default_timezone_set("Asia/Jakarta");

if (!isset($_SESSION["anggota_id"])) {
    header("Location: login.php");
    exit;
}
$anggota = (int) $_SESSION["anggota_id"];

// Proses pengembalian
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (verify_csrf()) {
        $id       = (int) $_POST["id"];
        $hari_ini = date("Y-m-d");

        $s = mysqli_prepare(
            $koneksi,
            "UPDATE peminjaman p JOIN buku b ON b.kode_buku = p.kode_buku
             SET p.status = 'Dikembalikan', p.tanggal_dikembalikan = ?, b.stok = b.stok + 1
             WHERE p.id = ? AND p.anggota_id = ? AND p.status = 'Dipinjam'"
        );
        mysqli_stmt_bind_param($s, "sii", $hari_ini, $id, $anggota);
        mysqli_stmt_execute($s);
    }

    header("Location: riwayat.php");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT p.id, b.judul, p.tanggal_pinjam, p.tanggal_kembali,
            p.tanggal_dikembalikan, p.status,
            CASE
                WHEN p.status = 'Dipinjam'
                    THEN GREATEST(DATEDIFF(CURDATE(), p.tanggal_kembali), 0)
                WHEN p.tanggal_dikembalikan IS NOT NULL
                    THEN GREATEST(DATEDIFF(p.tanggal_dikembalikan, p.tanggal_kembali), 0)
                ELSE 0
            END AS hari_telat
     FROM peminjaman p JOIN buku b ON b.kode_buku = p.kode_buku
     WHERE p.anggota_id = ? ORDER BY p.id DESC"
);
mysqli_stmt_bind_param($stmt, "i", $anggota);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman | WASTU LIBRARY</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/tema.css?v=3">
</head>

<body>
    <header class="bar-detail">
        <a href="index.php" class="logo-detail">WASTU LIBRARY</a>
        <a href="index.php" class="kembali-detail">&larr; Kembali ke Koleksi</a>
    </header>

    <div class="riwayat">
        <h2>Riwayat Peminjaman</h2>
        <table>
            <tr>
                <th>Judul</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Dikembalikan</th>
                <th>Denda</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php while ($r = mysqli_fetch_assoc($hasil)) { ?>
                <tr>
                    <td>
                        <?php echo htmlspecialchars($r["judul"]); ?><br>
                        <a href="bukti.php?id=<?php echo (int) $r["id"]; ?>">Lihat bukti</a>
                    </td>
                    <td><?php echo htmlspecialchars($r["tanggal_pinjam"]); ?></td>
                    <td><?php echo htmlspecialchars($r["tanggal_kembali"]); ?></td>
                    <td><?php echo htmlspecialchars($r["tanggal_dikembalikan"] ?? "-"); ?></td>
                    <td>
                        <?php
                        $denda = $r["hari_telat"] * 1000;
                        echo $denda > 0
                            ? "<span style='color:#c91525'>Rp " . number_format($denda, 0, ",", ".")
                            . " (" . (int) $r["hari_telat"] . " hari)</span>"
                            : "-";
                        ?>
                    </td>
                    <td><?php echo htmlspecialchars($r["status"]); ?></td>
                    <td>
                        <?php if ($r["status"] == "Dipinjam") { ?>
                            <form method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo (int) $r["id"]; ?>">
                                <button type="submit">Kembalikan</button>
                            </form>
                        <?php } else {
                            echo "-";
                        } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <p><a href="index.php">Kembali ke Beranda</a></p>
    </div>
</body>

</html>
