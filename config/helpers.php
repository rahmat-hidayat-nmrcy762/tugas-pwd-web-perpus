<?php
/**
 * Shared helpers for WASTU LIBRARY.
 * Safe escaping, CSRF protection, role checks, flash messages, and formatting.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type, // success | error | warning | info
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function is_logged_in(): bool
{
    return isset($_SESSION['anggota_id']) && (int) $_SESSION['anggota_id'] > 0;
}

function current_user(mysqli $koneksi): ?array
{
    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }
    if (!is_logged_in()) {
        $cached = null;
        return null;
    }
    $id = (int) $_SESSION['anggota_id'];
    $stmt = mysqli_prepare($koneksi, "SELECT id, nama, nim, role FROM anggota WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res) ?: null;
    mysqli_stmt_close($stmt);
    $cached = $row;
    return $cached;
}

function is_admin(mysqli $koneksi): bool
{
    $user = current_user($koneksi);
    return $user !== null && ($user['role'] ?? '') === 'admin';
}

function category_icon(string $kategori): string
{
    $k = mb_strtolower(trim($kategori));
    return match (true) {
        str_contains($k, 'novel'), str_contains($k, 'fiksi'), str_contains($k, 'sastra') => 'bi-book-half',
        str_contains($k, 'pengembangan'), str_contains($k, 'self'), str_contains($k, 'psikologi') => 'bi-compass',
        str_contains($k, 'teknologi'), str_contains($k, 'komputer'), str_contains($k, 'informatika'), str_contains($k, 'sains') => 'bi-cpu',
        str_contains($k, 'sejarah'), str_contains($k, 'budaya') => 'bi-bank',
        str_contains($k, 'bisnis'), str_contains($k, 'ekonomi'), str_contains($k, 'manajemen') => 'bi-graph-up-arrow',
        str_contains($k, 'agama'), str_contains($k, 'filsafat') => 'bi-stars',
        str_contains($k, 'pendidikan'), str_contains($k, 'akademik'), str_contains($k, 'referensi') => 'bi-mortarboard',
        str_contains($k, 'kesehatan'), str_contains($k, 'medis') => 'bi-heart-pulse',
        str_contains($k, 'hukum'), str_contains($k, 'politik') => 'bi-shield-check',
        default => 'bi-journals',
    };
}

function format_tanggal_id(?string $date): string
{
    if (!$date || $date === '0000-00-00') {
        return '-';
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];
    $ts = strtotime($date);
    if (!$ts) {
        return $date;
    }
    return date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function book_cover_url(?string $gambar, string $prefix = ''): string
{
    $file = basename((string) $gambar);
    if ($file === '') {
        return '';
    }
    $diskPath = __DIR__ . '/../assets/gambar/' . $file;
    if (!is_file($diskPath)) {
        return '';
    }
    return $prefix . 'assets/gambar/' . rawurlencode($file);
}

function clean_meta(?string $value, string $fallback = 'Belum dicantumkan'): string
{
    $v = trim((string) ($value ?? ''));
    return ($v === '' || $v === '-') ? $fallback : $v;
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'Dikembalikan' => 'badge-success',
        'Dipinjam'     => 'badge-warning',
        'Menunggu'     => 'badge-info',
        'Ditolak'      => 'badge-danger',
        default        => 'badge-neutral',
    };
}

function safe_upload_cover(array $file, string $kode, string $targetDir): array
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Pilih file sampul buku (maksimal 2 MB).'];
    }
    $izin = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info = @getimagesize($file['tmp_name']);
    $tipe = $info['mime'] ?? '';

    if (!isset($izin[$tipe])) {
        return ['ok' => false, 'error' => 'Sampul harus berupa gambar JPG, PNG, atau WEBP.'];
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Ukuran sampul maksimal 2 MB.'];
    }

    $dasar  = strtolower(preg_replace('/[^A-Za-z0-9]/', '', $kode)) ?: 'buku';
    $gambar = $dasar . '-' . time() . '.' . $izin[$tipe];
    $tujuan = rtrim($targetDir, '/') . '/' . $gambar;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar sampul.'];
    }

    return ['ok' => true, 'filename' => $gambar, 'path' => $tujuan];
}
