<?php
require __DIR__ . "/cek_admin.php";
/** @var mysqli $koneksi */
date_default_timezone_set("Asia/Jakarta");

// Tandai buku dikembalikan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (verify_csrf()) {
        $id       = (int) $_POST["id"];
        $hari_ini = date("Y-m-d");
        $s = mysqli_prepare(
            $koneksi,
            "UPDATE peminjaman p JOIN buku b ON b.kode_buku = p.kode_buku
             SET p.status = 'Dikembalikan', p.tanggal_dikembalikan = ?, b.stok = b.stok + 1
             WHERE p.id = ? AND p.status = 'Dipinjam'"
        );
        mysqli_stmt_bind_param($s, "si", $hari_ini, $id);
        mysqli_stmt_execute($s);
    }
    header("Location: peminjaman.php");
    exit;
}

$cari   = trim($_GET["cari"] ?? "");
$kata   = "%$cari%";
$idcari = (int) preg_replace('/\D/', '', $cari);

$s = mysqli_prepare(
    $koneksi,
    "SELECT p.id, a.nim, a.nama, b.judul, p.tanggal_pinjam, p.tanggal_kembali,
            p.tanggal_dikembalikan, p.status,
            CASE
                WHEN p.status = 'Dipinjam'
                    THEN GREATEST(DATEDIFF(CURDATE(), p.tanggal_kembali), 0)
                WHEN p.tanggal_dikembalikan IS NOT NULL
                    THEN GREATEST(DATEDIFF(p.tanggal_dikembalikan, p.tanggal_kembali), 0)
                ELSE 0
            END AS hari_telat
     FROM peminjaman p
     JOIN anggota a ON a.id = p.anggota_id
     JOIN buku b ON b.kode_buku = p.kode_buku
     WHERE a.nim LIKE ? OR a.nama LIKE ? OR p.id = ?
     ORDER BY p.id DESC"
);
mysqli_stmt_bind_param($s, "ssi", $kata, $kata, $idcari);
mysqli_stmt_execute($s);
$hasil = mysqli_stmt_get_result($s);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman | WASTU LIBRARY</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=4">
</head>

<body>
    <?php include __DIR__ . "/menu.php"; ?>
    <main class="isi-admin">
        <h2>Data Peminjaman</h2>

        <form method="GET" style="margin-bottom: 20px;">
            <input type="text" name="cari" placeholder="Nomor bukti, NIM, atau nama"
                value="<?php echo htmlspecialchars($cari); ?>"
                style="padding: 10px; width: 280px; max-width: 100%; border:1px solid #cfc6b2; background:#fff;">
            <button type="submit">Cari</button>
        </form>

        <div class="riwayat">
            <table>
                <tr>
                    <th>Nomor</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Judul</th>
                    <th>Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Dikembalikan</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($r = mysqli_fetch_assoc($hasil)) { ?>
                    <tr>
                        <td>PJM-<?php echo str_pad($r["id"], 5, "0", STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($r["nim"]); ?></td>
                        <td><?php echo htmlspecialchars($r["nama"]); ?></td>
                        <td><?php echo htmlspecialchars($r["judul"]); ?></td>
                        <td><?php echo htmlspecialchars($r["tanggal_pinjam"]); ?></td>
                        <td><?php echo htmlspecialchars($r["tanggal_kembali"]); ?></td>
                        <td><?php echo htmlspecialchars($r["tanggal_dikembalikan"] ?? "-"); ?></td>
                        <td>
                            <?php
                            $denda = $r["hari_telat"] * 1000;
                            echo $denda > 0
                                ? "<span style='color:#dc2626'>Rp " . number_format($denda, 0, ",", ".")
                                . " (" . (int) $r["hari_telat"] . " hari)</span>"
                                : "-";
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($r["status"]); ?></td>
                        <td>
                            <?php if ($r["status"] == "Dipinjam") { ?>
                                <form method="POST" onsubmit="return confirm('Tandai buku sudah dikembalikan?')">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="id" value="<?php echo (int) $r["id"]; ?>">
                                    <button type="submit">Dikembalikan</button>
                                </form>
                            <?php } else {
                                echo "-";
                            } ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>

</html>
