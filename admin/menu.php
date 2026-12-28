<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php $halaman = basename($_SERVER["PHP_SELF"]); ?>
<aside class="sidebar">
    <h1>WASTU LIBRARY</h1>
    <span class="peran">PANEL ADMIN</span>

    <a href="dasboard.php" class="<?php echo $halaman == 'dasboard.php' ? 'aktif' : ''; ?>">
        <i class="bi bi-speedometer2"></i> Dasbor
    </a>
    <a href="buku.php" class="<?php echo in_array($halaman, ['buku.php', 'edit_buku.php']) ? 'aktif' : ''; ?>">
        <i class="bi bi-book"></i> Kelola Buku
    </a>
    <a href="kategori.php" class="<?php echo $halaman == 'kategori.php' ? 'aktif' : ''; ?>">
        <i class="bi bi-tags"></i> Kategori Buku
    </a>
    <a href="peminjaman.php" class="<?php echo $halaman == 'peminjaman.php' ? 'aktif' : ''; ?>">
        <i class="bi bi-journal-check"></i> Data Peminjaman
    </a>
    <a href="pengguna.php" class="<?php echo $halaman == 'pengguna.php' ? 'aktif' : ''; ?>">
        <i class="bi bi-people"></i> Data Anggota
    </a>

    <div class="garis"></div>

    <a href="../index.php"><i class="bi bi-house"></i> Lihat Website</a>
    <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Keluar</a>
</aside>
