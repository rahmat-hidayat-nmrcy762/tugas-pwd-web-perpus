<?php
require __DIR__ . "/cek_admin.php";
/** @var mysqli $koneksi */

$opsi_kategori = mysqli_query($koneksi, "SELECT DISTINCT kategori FROM buku ORDER BY kategori");
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) {
        $pesan = "Sesi formulir tidak valid. Silakan coba lagi.";
    } else {
        $kode      = trim($_POST["kode"] ?? "");
        $judul     = trim($_POST["judul"] ?? "");
        $penulis   = trim($_POST["penulis"] ?? "");
        $stok      = max(0, (int) ($_POST["stok"] ?? 0));
        $penerbit  = trim($_POST["penerbit"] ?? "");
        $tahun     = trim($_POST["tahun"] ?? "");
        $deskripsi = trim($_POST["deskripsi"] ?? "");
        $kategori  = trim($_POST["kategori"] ?? "") ?: "Umum";

        $upload = safe_upload_cover($_FILES["sampul"] ?? [], $kode, __DIR__ . "/../assets/gambar");

        if (!$upload["ok"]) {
            $pesan = $upload["error"];
        } else {
            $gambar = $upload["filename"];
            $tujuan = $upload["path"];
            $s = mysqli_prepare(
                $koneksi,
                "INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun, stok, gambar, deskripsi, kategori)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param(
                $s,
                "sssssisss",
                $kode,
                $judul,
                $penulis,
                $penerbit,
                $tahun,
                $stok,
                $gambar,
                $deskripsi,
                $kategori
            );

            if (mysqli_stmt_execute($s)) {
                $pesan = "Buku ditambahkan.";
            } else {
                if (is_file($tujuan)) {
                    unlink($tujuan);
                }
                $pesan = "Gagal, kode buku mungkin sudah dipakai.";
            }
        }
    }
}

function hitung($koneksi, $sql)
{
    return (int) mysqli_fetch_row(mysqli_query($koneksi, $sql))[0];
}
$total_judul   = hitung($koneksi, "SELECT COUNT(*) FROM buku");
$total_stok    = hitung($koneksi, "SELECT COALESCE(SUM(stok), 0) FROM buku");
$sedang_pinjam = hitung($koneksi, "SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'");
$total_anggota = hitung($koneksi, "SELECT COUNT(*) FROM anggota WHERE role = 'mahasiswa'");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Admin | WASTU LIBRARY</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>
    <?php include __DIR__ . "/menu.php"; ?>

    <main class="isi-admin">
        <h2>Dasbor</h2>

        <div class="statistik">
            <div class="kartu"><span>Judul Buku</span><strong><?php echo $total_judul; ?></strong></div>
            <div class="kartu"><span>Total Stok Tersedia</span><strong><?php echo $total_stok; ?></strong></div>
            <div class="kartu"><span>Sedang Dipinjam</span><strong><?php echo $sedang_pinjam; ?></strong></div>
            <div class="kartu"><span>Anggota</span><strong><?php echo $total_anggota; ?></strong></div>
        </div>

        <div class="form-box">
            <h2>Tambah Buku</h2>
            <?php if ($pesan != "") echo "<p class='pesan'>" . e($pesan) . "</p>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <label>Kode Buku</label><input type="text" name="kode" required>
                <label>Judul</label><input type="text" name="judul" required>
                <label>Penulis</label><input type="text" name="penulis" required>
                <label>Kategori</label>
                <input type="text" name="kategori" list="daftar-kategori" placeholder="Pilih atau ketik kategori baru" required>
                <datalist id="daftar-kategori">
                    <?php while ($o = mysqli_fetch_assoc($opsi_kategori)) { ?>
                        <option value="<?php echo htmlspecialchars($o["kategori"]); ?>">
                    <?php } ?>
                </datalist>
                <label>Penerbit</label>
                <input type="text" name="penerbit" placeholder="Boleh dikosongkan">
                <label>Tahun Terbit</label>
                <input type="text" name="tahun" placeholder="Boleh dikosongkan">
                <label>Stok</label><input type="number" name="stok" min="0" required>
                <label>Deskripsi Buku</label>
                <textarea name="deskripsi" rows="5" required></textarea>
                <label>Sampul Buku (JPG, PNG, atau WEBP, maks. 2 MB)</label>
                <input type="file" name="sampul" accept="image/jpeg,image/png,image/webp" required>
                <button type="submit">Simpan</button>
            </form>
        </div>
    </main>
</body>

</html>
