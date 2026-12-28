<?php
/**
 * Isolated helper rendering ONLY the latest Navbar & Hero section.
 * Everything below the hero stays on WASTU LIBRARY's original design.
 */

function render_latest_fonts(): void
{
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/hero-latest.css?v=20261225c">
    <?php
}

function render_latest_navbar(mysqli $koneksi, string $active = 'beranda', string $searchValue = ''): void
{
    $user = current_user($koneksi);
    $isAdmin = $user !== null && ($user['role'] ?? '') === 'admin';
    $initials = '';
    if ($user) {
        $parts = preg_split('/\s+/', trim($user['nama']));
        $initials = strtoupper(substr($parts[0] ?? '', 0, 1) . substr($parts[1] ?? '', 0, 1));
    }
    ?>
    <header class="site-header" id="siteHeader">
        <div class="wl-container header-inner">
            <a href="index.php" class="brand" aria-label="WASTU LIBRARY Beranda">
                <span class="brand-mark" aria-hidden="true">
                    <i class="bi bi-book"></i>
                </span>
                <span class="brand-text">
                    <span class="brand-name">WASTU LIBRARY</span>
                    <span class="brand-sub">STT Wastukancana</span>
                </span>
            </a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="index.php" class="nav-link <?php echo $active === 'beranda' ? 'active' : ''; ?>">Beranda</a>
                <a href="katalog.php" class="nav-link <?php echo $active === 'katalog' ? 'active' : ''; ?>">Katalog</a>
                <a href="index.php#kategori" class="nav-link <?php echo $active === 'kategori' ? 'active' : ''; ?>">Kategori</a>
                <a href="index.php#tentang" class="nav-link <?php echo $active === 'tentang' ? 'active' : ''; ?>">Tentang</a>
                <?php if ($user) { ?>
                    <a href="riwayat.php" class="nav-link <?php echo $active === 'riwayat' ? 'active' : ''; ?>">Riwayat</a>
                <?php } ?>
                <?php if ($isAdmin) { ?>
                    <a href="admin/dasboard.php" class="nav-link nav-link-admin">
                        <i class="bi bi-grid-1x2"></i> Admin
                    </a>
                <?php } ?>
            </nav>

            <div class="header-actions">
                <form class="nav-search" action="index.php#daftar-buku" method="GET" role="search">
                    <i class="bi bi-search nav-search-icon" aria-hidden="true"></i>
                    <input type="search" name="cari" placeholder="Cari buku..." aria-label="Cari buku" value="<?php echo e($searchValue); ?>">
                </form>

                <?php if ($user) { ?>
                    <div class="wl-dropdown" data-wl-dropdown>
                        <button type="button" class="account-btn" data-wl-dropdown-toggle aria-expanded="false" aria-haspopup="true">
                            <span class="avatar" aria-hidden="true"><?php echo e($initials ?: 'U'); ?></span>
                            <span class="account-name"><?php echo e(explode(' ', trim($user['nama']))[0]); ?></span>
                            <i class="bi bi-chevron-down account-caret" aria-hidden="true"></i>
                        </button>
                        <div class="wl-dropdown-menu" role="menu">
                            <div class="wl-dropdown-header">
                                <strong><?php echo e($user['nama']); ?></strong>
                                <span>NIM <?php echo e($user['nim']); ?></span>
                            </div>
                            <div class="wl-dropdown-divider"></div>
                            <a href="riwayat.php" class="wl-dropdown-item" role="menuitem">
                                <i class="bi bi-clock-history"></i> Riwayat Peminjaman
                            </a>
                            <?php if ($isAdmin) { ?>
                                <a href="admin/dasboard.php" class="wl-dropdown-item" role="menuitem">
                                    <i class="bi bi-speedometer2"></i> Dasbor Admin
                                </a>
                            <?php } ?>
                            <div class="wl-dropdown-divider"></div>
                            <a href="logout.php" class="wl-dropdown-item" role="menuitem">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </a>
                        </div>
                    </div>
                <?php } else { ?>
                    <a href="login.php" class="wl-btn wl-btn-secondary wl-btn-sm nav-login-btn">Masuk</a>
                    <a href="register.php" class="wl-btn wl-btn-primary wl-btn-sm nav-register-btn">Daftar</a>
                <?php } ?>

                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileDrawer">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div class="drawer-backdrop" id="drawerBackdrop" aria-hidden="true"></div>
    <aside class="mobile-drawer" id="mobileDrawer" aria-label="Menu mobile">
        <div class="drawer-head">
            <a href="index.php" class="brand">
                <span class="brand-mark" aria-hidden="true"><i class="bi bi-book"></i></span>
                <span class="brand-text">
                    <span class="brand-name">WASTU LIBRARY</span>
                    <span class="brand-sub">STT Wastukancana</span>
                </span>
            </a>
            <button type="button" class="drawer-close-btn" id="mobileMenuClose" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form class="drawer-search" action="index.php#daftar-buku" method="GET" role="search">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="cari" placeholder="Cari judul, penulis, atau kode..." value="<?php echo e($searchValue); ?>">
        </form>

        <nav class="drawer-nav">
            <a href="index.php" class="<?php echo $active === 'beranda' ? 'active' : ''; ?>"><i class="bi bi-house-door"></i> Beranda</a>
            <a href="katalog.php" class="<?php echo $active === 'katalog' ? 'active' : ''; ?>"><i class="bi bi-book"></i> Katalog Buku</a>
            <a href="index.php#kategori"><i class="bi bi-grid"></i> Kategori</a>
            <a href="index.php#tentang"><i class="bi bi-info-circle"></i> Tentang Kami</a>
            <?php if ($user) { ?>
                <a href="riwayat.php" class="<?php echo $active === 'riwayat' ? 'active' : ''; ?>"><i class="bi bi-clock-history"></i> Riwayat Peminjaman</a>
            <?php } ?>
            <?php if ($isAdmin) { ?>
                <a href="admin/dasboard.php"><i class="bi bi-speedometer2"></i> Dasbor Admin</a>
            <?php } ?>
        </nav>

        <div class="drawer-footer">
            <?php if ($user) { ?>
                <div class="drawer-user">
                    <strong><?php echo e($user['nama']); ?></strong>
                    <span>NIM <?php echo e($user['nim']); ?> &middot; <?php echo $isAdmin ? 'Admin' : 'Mahasiswa'; ?></span>
                </div>
                <a href="logout.php" class="wl-btn wl-btn-secondary wl-btn-block"><i class="bi bi-box-arrow-right"></i> Keluar</a>
            <?php } else { ?>
                <a href="login.php" class="wl-btn wl-btn-secondary wl-btn-block">Masuk</a>
                <a href="register.php" class="wl-btn wl-btn-primary wl-btn-block">Daftar Anggota</a>
            <?php } ?>
        </div>
    </aside>
    <script src="assets/js/hero-latest.js?v=20261225c" defer></script>
    <?php
}

function render_latest_hero(array $heroBooks, string $searchValue = ''): void
{
    ?>
    <section class="hero">
        <div class="wl-container hero-grid">
            <div class="hero-content">
                <span class="hero-kicker">Perpustakaan STT Wastukancana</span>
                <h1 class="hero-title">Temukan Pengetahuan, Mulai Petualangan Membaca.</h1>
                <p class="hero-desc">
                    Jelajahi koleksi buku WASTU LIBRARY dan temukan referensi terbaik untuk mendukung perjalanan akademikmu.
                </p>

                <form class="hero-search" action="index.php#daftar-buku" method="GET" role="search">
                    <i class="bi bi-search hero-search-icon" aria-hidden="true"></i>
                    <input
                        type="search"
                        name="cari"
                        placeholder="Cari judul buku, penulis, atau kode koleksi..."
                        aria-label="Cari buku di WASTU LIBRARY"
                        value="<?php echo e($searchValue); ?>">
                    <button type="submit" class="wl-btn wl-btn-primary">Cari Buku</button>
                </form>

                <div class="hero-cta-row">
                    <a href="index.php#daftar-buku" class="wl-btn wl-btn-primary wl-btn-lg">
                        <i class="bi bi-compass"></i> Jelajahi Koleksi
                    </a>
                    <a href="index.php#kategori" class="wl-btn wl-btn-secondary wl-btn-lg">
                        <i class="bi bi-grid"></i> Lihat Kategori
                    </a>
                </div>
            </div>

            <?php if (count($heroBooks) > 0) { ?>
                <div class="hero-visual">
                    <div class="hero-arch">
                        <div class="hero-book-stack">
                            <?php
                            $positions = ['is-left', 'is-center', 'is-right'];
                            $ordered = count($heroBooks) === 3
                                ? [$heroBooks[1], $heroBooks[0], $heroBooks[2]]
                                : $heroBooks;
                            foreach ($ordered as $idx => $hb) {
                                $pos = count($ordered) === 3 ? ($positions[$idx] ?? '') : 'is-center';
                                $src = book_cover_url($hb['gambar']);
                                if ($src === '') continue;
                                ?>
                                <a href="detail-buku.php?kode=<?php echo urlencode($hb['kode_buku']); ?>"
                                   class="hero-book-card <?php echo $pos; ?>"
                                   title="<?php echo e($hb['judul']); ?>">
                                    <img src="<?php echo e($src); ?>" alt="<?php echo e($hb['judul']); ?>">
                                </a>
                            <?php } ?>
                        </div>
                        <span class="hero-arch-caption">Koleksi Pilihan Perpustakaan</span>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
    <?php
}
