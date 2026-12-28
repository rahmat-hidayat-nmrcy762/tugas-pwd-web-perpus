<?php
require __DIR__ . "/cek_admin.php";
/** @var mysqli $koneksi */

$daftar = mysqli_query(
    $koneksi,
    "SELECT a.id, a.nama, a.nim, a.role, a.tanggal_daftar,
            (SELECT COUNT(*) FROM peminjaman p WHERE p.anggota_id = a.id) AS total_pinjam
     FROM anggota a
     ORDER BY a.role ASC, a.id DESC"
);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota | WASTU LIBRARY</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=7">
</head>

<body>
    <?php include __DIR__ . "/menu.php"; ?>
    <main class="isi-admin">
        <h2>Data Anggota</h2>
        <div class="riwayat">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Role</th>
                    <th>Tanggal Daftar</th>
                    <th>Total Pinjam</th>
                </tr>
                <?php while ($u = mysqli_fetch_assoc($daftar)) { ?>
                    <tr>
                        <td><?php echo (int) $u["id"]; ?></td>
                        <td><?php echo htmlspecialchars($u["nama"]); ?></td>
                        <td><?php echo htmlspecialchars($u["nim"]); ?></td>
                        <td><?php echo htmlspecialchars($u["role"]); ?></td>
                        <td><?php echo htmlspecialchars($u["tanggal_daftar"] ?? "-"); ?></td>
                        <td><?php echo (int) $u["total_pinjam"]; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </main>
</body>

</html>
