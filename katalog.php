<?php
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/config/helpers.php";
require_once __DIR__ . "/config/layout_public.php";

$cari     = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');
$urut     = trim($_GET['urut'] ?? 'kode');
$perPage  = 8;
$page     = max(1, (int) ($_GET['halaman'] ?? 1));

$allowedSort = [
    'kode'       => 'kode_buku ASC',
    'terbaru'    => 'kode_buku DESC',
    'judul_asc'  => 'judul ASC',
    'judul_desc' => 'judul DESC',
    'stok'       => 'stok DESC',
];
if (!isset($allowedSort[$urut])) {
    $urut = 'kode';
}
$orderBy = $allowedSort[$urut];

$katRes = mysqli_query($koneksi, "SELECT kategori, COUNT(*) AS jumlah FROM buku GROUP BY kategori ORDER BY kategori ASC");
$categories = mysqli_fetch_all($katRes, MYSQLI_ASSOC);

$kata = "%$cari%";
$countStmt = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) FROM buku
     WHERE (judul LIKE ? OR penulis LIKE ? OR kode_buku LIKE ?)
       AND (? = '' OR kategori = ?)"
);
mysqli_stmt_bind_param($countStmt, "sssss", $kata, $kata, $kata, $kategori, $kategori);
mysqli_stmt_execute($countStmt);
$totalRows = (int) mysqli_fetch_row(mysqli_stmt_get_result($countStmt))[0];
mysqli_stmt_close($countStmt);

$totalPages = max(1, (int) ceil($totalRows / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$dataStmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM buku
     WHERE (judul LIKE ? OR penulis LIKE ? OR kode_buku LIKE ?)
       AND (? = '' OR kategori = ?)
     ORDER BY $orderBy
     LIMIT ? OFFSET ?"
);
mysqli_stmt_bind_param($dataStmt, "sssssii", $kata, $kata, $kata, $kategori, $kategori, $perPage, $offset);
mysqli_stmt_execute($dataStmt);
$semua = mysqli_fetch_all(mysqli_stmt_get_result($dataStmt), MYSQLI_ASSOC);
mysqli_stmt_close($dataStmt);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - WASTU LIBRARY</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <link rel="stylesheet" href="assets/css/tema.css?v=3">
    <?php render_latest_fonts(); ?>
</head>

<body>
    <?php render_latest_navbar($koneksi, 'katalog', $cari); ?>

    <section class="kategori" id="kategori">
        <h2>Kategori Buku</h2>
        <div class="daftar-kategori">
            <a href="katalog.php" class="chip <?php echo $kategori == '' ? 'aktif' : ''; ?>">Semua</a>
            <?php foreach ($categories as $k) { ?>
                <a href="katalog.php?kategori=<?php echo urlencode($k['kategori']); ?><?php echo $cari !== '' ? '&cari=' . urlencode($cari) : ''; ?>"
                    class="chip <?php echo $kategori == $k['kategori'] ? 'aktif' : ''; ?>">
                    <?php echo htmlspecialchars($k['kategori']); ?> (<?php echo (int) $k['jumlah']; ?>)
                </a>
            <?php } ?>
        </div>
    </section>

    <section class="koleksi" id="daftar-buku">
        <section class="kotak-section">
            <div class="judul-bagian">
                <h2>Katalog Buku</h2>
                <p>Menampilkan <?php echo count($semua); ?> dari <?php echo $totalRows; ?> koleksi buku.</p>
            </div>

            <form method="GET" action="katalog.php" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px;">
                <input type="text" name="cari" placeholder="Cari judul, penulis, atau kode buku"
                    value="<?php echo htmlspecialchars($cari); ?>"
                    style="flex:1; min-width:220px; padding:10px 14px; border:1px solid #ddd5c4; border-radius:4px;">
                <?php if ($kategori !== '') { ?>
                    <input type="hidden" name="kategori" value="<?php echo htmlspecialchars($kategori); ?>">
                <?php } ?>
                <select name="urut" onchange="this.form.submit()"
                    style="padding:10px 12px; border:1px solid #ddd5c4; border-radius:4px; background:#fff;">
                    <option value="kode" <?php echo $urut === 'kode' ? 'selected' : ''; ?>>Urutan Kode</option>
                    <option value="terbaru" <?php echo $urut === 'terbaru' ? 'selected' : ''; ?>>Terbaru</option>
                    <option value="judul_asc" <?php echo $urut === 'judul_asc' ? 'selected' : ''; ?>>Judul A–Z</option>
                    <option value="judul_desc" <?php echo $urut === 'judul_desc' ? 'selected' : ''; ?>>Judul Z–A</option>
                    <option value="stok" <?php echo $urut === 'stok' ? 'selected' : ''; ?>>Stok Terbanyak</option>
                </select>
                <button type="submit" class="tombol-utama" style="padding:10px 20px; border:none; cursor:pointer;">Cari</button>
                <?php if ($cari !== '' || $kategori !== '') { ?>
                    <a href="katalog.php" class="chip">Reset</a>
                <?php } ?>
            </form>

            <?php if (count($semua) == 0) { ?>
                <p>Buku tidak ditemukan. <a href="katalog.php">Tampilkan semua buku</a></p>
            <?php } else { ?>
                <div class="buku-container">
                    <?php foreach ($semua as $b) { ?>
                        <div class="buku-card">
                            <div class="cover-container">
                                <img src="assets/gambar/<?php echo htmlspecialchars($b['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($b['judul']); ?>">
                            </div>
                            <div class="buku-info">
                                <span class="kode"><?php echo htmlspecialchars($b['kode_buku']); ?></span>
                                <h3><?php echo htmlspecialchars($b['judul']); ?></h3>
                                <p class="penulis"><?php echo htmlspecialchars($b['penulis']); ?></p>
                                <div class="stok">Tersedia: <?php echo (int) $b['stok']; ?> buku</div>
                                <a href="detail-buku.php?kode=<?php echo urlencode($b['kode_buku']); ?>"
                                    class="tombol-pinjam">Lihat Detail</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <?php if ($totalPages > 1) { ?>
                    <div style="display:flex; justify-content:center; gap:8px; margin-top:28px; flex-wrap:wrap;">
                        <?php for ($p = 1; $p <= $totalPages; $p++) {
                            $qs = http_build_query(array_filter([
                                'cari' => $cari,
                                'kategori' => $kategori,
                                'urut' => $urut !== 'kode' ? $urut : '',
                                'halaman' => $p > 1 ? $p : '',
                            ]));
                            ?>
                            <a href="katalog.php<?php echo $qs ? '?' . $qs : ''; ?>"
                               class="chip <?php echo $p === $page ? 'aktif' : ''; ?>">
                                <?php echo $p; ?>
                            </a>
                        <?php } ?>
                    </div>
                <?php } ?>
            <?php } ?>
        </section>
    </section>

    <footer>
        <h3>WASTU LIBRARY</h3>
        <p>Sistem Informasi Perpustakaan STT Wastukancana</p>
        <p>© 2026 WASTU LIBRARY</p>
    </footer>

    <script src="assets/js/script.js?v=2"></script>
</body>

</html>
