<?php
require_once __DIR__ . "/../config/koneksi.php";
require_once __DIR__ . "/../config/helpers.php";

$admin_user = current_user($koneksi);
if (!$admin_user || ($admin_user['role'] ?? '') !== 'admin') {
    header("Location: ../login.php");
    exit;
}
