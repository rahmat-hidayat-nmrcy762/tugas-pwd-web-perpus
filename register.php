<?php
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/config/helpers.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf()) {
        $pesan = "Sesi formulir tidak valid. Silakan coba lagi.";
    } else {
        $nim      = trim($_POST["nim"] ?? "");
        $nama     = trim($_POST["nama"] ?? "");
        $password = $_POST["password"] ?? "";

        if (!ctype_digit($nim)) {
            $pesan = "NIM hanya boleh berisi angka.";
        } elseif ($nama == "" || strlen($password) < 6) {
            $pesan = "Nama wajib diisi dan password minimal 6 karakter.";
        } elseif ($password != ($_POST["ulangi"] ?? "")) {
            $pesan = "Ulangi password tidak sama.";
        } else {
            $cek = mysqli_prepare($koneksi, "SELECT nim FROM anggota WHERE nim = ?");
            mysqli_stmt_bind_param($cek, "s", $nim);
            mysqli_stmt_execute($cek);

            if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
                $pesan = "NIM sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $s = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO anggota (nim, nama, password) VALUES (?, ?, ?)"
                );
                mysqli_stmt_bind_param($s, "sss", $nim, $nama, $hash);
                if (mysqli_stmt_execute($s)) {
                    header("Location: login.php?daftar=berhasil");
                    exit;
                }
                $pesan = "Pendaftaran gagal.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | WASTU LIBRARY</title>
    <link rel="stylesheet" href="assets/css/login.css?v=3">
    <script src="assets/js/login.js?v=1" defer></script>
</head>

<body class="halaman-login">
    <section class="panel-kolase">
        <div class="kolase-grid" aria-hidden="true">
            <img src="assets/gambar/3726mdpl.jpg" alt="">
            <img src="assets/gambar/atomic-habits.webp" alt="">
            <img src="assets/gambar/berpikir-cepat.jpg" alt="">
            <img src="assets/gambar/bk006-1797589391.jpg" alt="">
            <img src="assets/gambar/filosofi-teras.jpg" alt="">
            <img src="assets/gambar/rembulan.jpg" alt="">
        </div>
        <div class="kolase-konten">
            <span class="kolase-label">Keanggotaan Mahasiswa</span>
            <h1>WASTU LIBRARY</h1>
            <div class="kolase-garis"></div>
            <p>
                Daftar menggunakan NIM untuk mengakses seluruh koleksi buku
                perpustakaan STT Wastukancana dan mulai meminjam buku.
            </p>
        </div>
    </section>

    <main class="panel-form">
        <div class="form-box">
            <h2>Daftar Akun</h2>
            <p class="sub">Lengkapi data berikut untuk membuat akun anggota WASTU LIBRARY.</p>
            <?php if ($pesan != "") echo "<p class='pesan'>" . e($pesan) . "</p>"; ?>
            <form method="POST">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label for="nim">NIM</label>
                    <div class="input-wrap">
                        <svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <circle cx="9" cy="12" r="2" />
                            <path d="M13.5 10h4M13.5 14h3" />
                        </svg>
                        <input type="text" id="nim" name="nim" inputmode="numeric" placeholder="Masukkan NIM (hanya angka)" required>
                    </div>
                </div>

                <div class="field">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-wrap">
                        <svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 20a7 7 0 0 1 14 0" />
                        </svg>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-wrap has-toggle">
                        <svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="5" y="11" width="14" height="9" rx="2" />
                            <path d="M8 11V8a4 4 0 0 1 8 0v3" />
                        </svg>
                        <input type="password" id="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
                        <button type="button" class="toggle-sandi" data-target="password" aria-label="Tampilkan password" aria-pressed="false">
                            <svg class="ikon-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="ikon-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3l18 18" />
                                <path d="M10.58 10.58a3 3 0 0 0 4.24 4.24" />
                                <path d="M9.88 5.09A9.77 9.77 0 0 1 12 5c6.5 0 10 7 10 7a17.9 17.9 0 0 1-3.17 4.27" />
                                <path d="M6.61 6.61A17.7 17.7 0 0 0 2 12s3.5 7 10 7a9.9 9.9 0 0 0 5.39-1.61" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="field">
                    <label for="ulangi">Ulangi Password</label>
                    <div class="input-wrap has-toggle">
                        <svg class="input-ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="5" y="11" width="14" height="9" rx="2" />
                            <path d="M8 11V8a4 4 0 0 1 8 0v3" />
                        </svg>
                        <input type="password" id="ulangi" name="ulangi" minlength="6" placeholder="Ulangi password" required>
                        <button type="button" class="toggle-sandi" data-target="ulangi" aria-label="Tampilkan ulangi password" aria-pressed="false">
                            <svg class="ikon-buka" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg class="ikon-tutup" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3l18 18" />
                                <path d="M10.58 10.58a3 3 0 0 0 4.24 4.24" />
                                <path d="M9.88 5.09A9.77 9.77 0 0 1 12 5c6.5 0 10 7 10 7a17.9 17.9 0 0 1-3.17 4.27" />
                                <path d="M6.61 6.61A17.7 17.7 0 0 0 2 12s3.5 7 10 7a9.9 9.9 0 0 0 5.39-1.61" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar</button>
            </form>
            <p class="tautan-bawah">
                Sudah punya akun? <a href="login.php">Masuk</a>
            </p>
        </div>
    </main>
</body>

</html>
