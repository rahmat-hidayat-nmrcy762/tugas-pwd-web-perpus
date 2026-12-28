<?php
require_once __DIR__ . "/config/koneksi.php";
require_once __DIR__ . "/config/helpers.php";

if (!isset($_SESSION["anggota_id"])) {
    header("Location: login.php");
    exit;
}

$id      = (int) ($_GET["id"] ?? 0);
$anggota = (int) $_SESSION["anggota_id"];

// Hanya pemilik peminjaman (atau admin) yang boleh melihat buktinya
if (is_admin($koneksi)) {
    $s = mysqli_prepare(
        $koneksi,
        "SELECT p.id, p.tanggal_pinjam, p.tanggal_kembali, p.status,
                a.nim, a.nama, b.kode_buku, b.judul
         FROM peminjaman p
         JOIN anggota a ON a.id = p.anggota_id
         JOIN buku b ON b.kode_buku = p.kode_buku
         WHERE p.id = ?"
    );
    mysqli_stmt_bind_param($s, "i", $id);
} else {
    $s = mysqli_prepare(
        $koneksi,
        "SELECT p.id, p.tanggal_pinjam, p.tanggal_kembali, p.status,
                a.nim, a.nama, b.kode_buku, b.judul
         FROM peminjaman p
         JOIN anggota a ON a.id = p.anggota_id
         JOIN buku b ON b.kode_buku = p.kode_buku
         WHERE p.id = ? AND p.anggota_id = ?"
    );
    mysqli_stmt_bind_param($s, "ii", $id, $anggota);
}
mysqli_stmt_execute($s);
$d = mysqli_fetch_assoc(mysqli_stmt_get_result($s));

if (!$d) {
    http_response_code(404);
    die("Bukti peminjaman tidak ditemukan.");
}

$nomor = "PJM-" . str_pad($d["id"], 5, "0", STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman | WASTU LIBRARY</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #efe8d8;
            color: #1e2a26;
        }

        .bukti {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border: 1px solid #ddd5c4;
            border-top: 4px solid #b8862f;
            border-radius: 4px;
        }

        .bukti-kepala {
            background: #214e3f;
            color: #fff;
            padding: 22px;
            text-align: center;
        }

        .bukti-kepala h1 {
            font-family: 'Lora', Georgia, serif;
            font-size: 20px;
            letter-spacing: 1px;
        }

        .bukti-kepala p {
            font-size: 12px;
            margin-top: 4px;
            color: #d9e4dd;
        }

        .nomor {
            text-align: center;
            padding: 20px;
            border-bottom: 2px dashed #cfc6b2;
        }

        .nomor span {
            font-size: 12px;
            letter-spacing: 1px;
            color: #6b6558;
        }

        .nomor strong {
            display: block;
            margin-top: 6px;
            font-family: 'Lora', Georgia, serif;
            font-size: 28px;
            letter-spacing: 3px;
            color: #214e3f;
        }

        .isi {
            padding: 20px 26px;
        }

        .baris {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 9px 0;
            font-size: 14px;
            border-bottom: 1px solid #ebe4d2;
        }

        .baris span {
            color: #6b6558;
        }

        .baris strong {
            text-align: right;
        }

        .catatan {
            margin: 0 26px 20px;
            padding: 12px;
            background: #f3e7c9;
            border-left: 4px solid #b8862f;
            font-size: 12px;
            color: #5c4513;
        }

        .tombol {
            display: flex;
            gap: 10px;
            padding: 0 26px 26px;
        }

        .tombol a,
        .tombol button {
            flex: 1;
            padding: 12px;
            border: 1px solid #214e3f;
            border-radius: 3px;
            background: #fff;
            color: #214e3f;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .tombol button {
            background: #214e3f;
            color: #fff;
        }

        .tombol button:hover {
            background: #173a2e;
        }

        @media print {
            body {
                background: #fff;
            }

            .bukti {
                border: 1px solid #999;
            }

            .tombol {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="bukti">
        <div class="bukti-kepala">
            <h1>WASTU LIBRARY</h1>
            <p>Bukti Peminjaman Buku · STT Wastukancana</p>
        </div>

        <div class="nomor">
            <span>NOMOR PEMINJAMAN</span>
            <strong><?php echo $nomor; ?></strong>
        </div>

        <div class="isi">
            <div class="baris"><span>Nama</span><strong><?php echo htmlspecialchars($d["nama"]); ?></strong></div>
            <div class="baris"><span>NIM</span><strong><?php echo htmlspecialchars($d["nim"]); ?></strong></div>
            <div class="baris"><span>Judul Buku</span><strong><?php echo htmlspecialchars($d["judul"]); ?></strong></div>
            <div class="baris"><span>Kode Buku</span><strong><?php echo htmlspecialchars($d["kode_buku"]); ?></strong></div>
            <div class="baris"><span>Tanggal Pinjam</span><strong><?php echo date("d-m-Y", strtotime($d["tanggal_pinjam"])); ?></strong></div>
            <div class="baris"><span>Tanggal Kembali</span><strong><?php echo date("d-m-Y", strtotime($d["tanggal_kembali"])); ?></strong></div>
            <div class="baris"><span>Status</span><strong><?php echo htmlspecialchars($d["status"]); ?></strong></div>
        </div>

        <p class="catatan">Tunjukkan bukti ini kepada petugas perpustakaan untuk mengambil buku.</p>

        <div class="tombol">
            <a href="index.php">Beranda</a>
            <button onclick="window.print()">Cetak</button>
        </div>
    </div>
</body>

</html>
