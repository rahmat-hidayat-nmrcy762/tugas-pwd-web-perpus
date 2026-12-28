<?php
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/config/helpers.php";
require_once __DIR__ . "/config/layout_public.php";

$cari     = trim($_GET["cari"] ?? "");
$kata     = "%$cari%";
$kategori = trim($_GET["kategori"] ?? "");

// Ambil buku unggulan untuk visual hero terbaru
$heroBooksRes = mysqli_query(
    $koneksi,
    "SELECT kode_buku, judul, gambar FROM buku ORDER BY stok DESC, kode_buku ASC LIMIT 3"
);
$heroBooks = mysqli_fetch_all($heroBooksRes, MYSQLI_ASSOC);

// Query asli untuk koleksi & filter
$s = mysqli_prepare(
    $koneksi,
    "SELECT * FROM buku
     WHERE (judul LIKE ? OR penulis LIKE ? OR kode_buku LIKE ?)
       AND (? = '' OR kategori = ?)
     ORDER BY kode_buku"
);
mysqli_stmt_bind_param($s, "sssss", $kata, $kata, $kata, $kategori, $kategori);
mysqli_stmt_execute($s);
$semua = mysqli_fetch_all(mysqli_stmt_get_result($s), MYSQLI_ASSOC);
mysqli_stmt_close($s);

$daftar_kategori = mysqli_query(
    $koneksi,
    "SELECT kategori, COUNT(*) AS jumlah FROM buku GROUP BY kategori ORDER BY kategori"
);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WASTU LIBRARY - Perpustakaan STT Wastukancana</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <link rel="stylesheet" href="assets/css/tema.css?v=3">
    <?php render_latest_fonts(); ?>
</head>

<body>
    <!-- NAVBAR TERBARU -->
    <?php render_latest_navbar($koneksi, 'beranda', $cari); ?>

    <!-- HERO SECTION TERBARU -->
    <?php render_latest_hero($heroBooks, $cari); ?>

    <!-- =====================================================
         BAGIAN DI BAWAH HERO: DESAIN ORIGINAL WASTU LIBRARY
         ===================================================== -->

    <!-- KATEGORI (ORIGINAL) -->
    <section class="kategori" id="kategori">
        <h2>Kategori Buku</h2>
        <div class="daftar-kategori">
            <a href="index.php#daftar-buku" class="chip <?php echo $kategori == '' ? 'aktif' : ''; ?>">Semua</a>
            <?php while ($k = mysqli_fetch_assoc($daftar_kategori)) { ?>
                <a href="index.php?kategori=<?php echo urlencode($k['kategori']); ?>#daftar-buku"
                    class="chip <?php echo $kategori == $k['kategori'] ? 'aktif' : ''; ?>">
                    <?php echo htmlspecialchars($k['kategori']); ?> (<?php echo (int) $k['jumlah']; ?>)
                </a>
            <?php } ?>
        </div>
    </section>

    <!-- KOLEKSI BUKU (ORIGINAL) -->
    <section class="koleksi" id="daftar-buku">
        <section class="kotak-section" id="koleksi">
            <div class="judul-bagian">
                <h2>Koleksi Buku</h2>
                <p>Temukan berbagai koleksi buku pilihan di WASTU LIBRARY.</p>
            </div>

            <?php if (count($semua) == 0) { ?>
                <p>Buku tidak ditemukan. <a href="index.php#daftar-buku">Tampilkan semua buku</a></p>
            <?php } else { ?>
                <!-- Baris geser -->
                <div class="geser-wrap">
                    <button type="button" class="geser-tombol kiri" onclick="geser(-1)" aria-label="Geser kiri">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <div class="geser" id="geser">
                        <?php foreach ($semua as $b) { ?>
                            <a class="geser-item" href="detail-buku.php?kode=<?php echo urlencode($b['kode_buku']); ?>">
                                <img src="assets/gambar/<?php echo htmlspecialchars($b['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($b['judul']); ?>"
                                    onerror="this.style.visibility='hidden'">
                                <strong><?php echo htmlspecialchars($b['judul']); ?></strong>
                                <span><?php echo htmlspecialchars($b['penulis']); ?></span>
                            </a>
                        <?php } ?>
                    </div>

                    <button type="button" class="geser-tombol kanan" onclick="geser(1)" aria-label="Geser kanan">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            <?php } ?>
        </section>

        <?php if (count($semua) > 0) { ?>
            <section class="kotak-section" id="semua-buku">
                <h3 class="judul-semua">Semua Buku</h3>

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
            </section>
        <?php } ?>
    </section>

    <!-- TENTANG (ORIGINAL) -->
    <section class="tentang" id="tentang">
        <h2>Tentang WASTU LIBRARY</h2>
        <p>
            WASTU LIBRARY merupakan sistem informasi
            perpustakaan STT Wastukancana yang membantu
            mahasiswa dalam mencari dan meminjam buku
            secara lebih mudah.
        </p>
    </section>

    <!-- FOOTER (ORIGINAL) -->
    <footer>
        <h3>WASTU LIBRARY</h3>
        <p>Sistem Informasi Perpustakaan STT Wastukancana</p>
        <p>© 2026 WASTU LIBRARY</p>
    </footer>

    <script src="assets/js/script.js?v=2"></script>
</body>

</html>
