<?php
session_start();

// ====== PENGATURAN DATABASE (sesuaikan saat hosting) ======
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'mar_store';

// ====== AKUN ADMIN ======
const ADMIN_USER = 'admin';
const ADMIN_PASS = 'admin123';

// ====== PENGATURAN TOKO (silakan ubah) ======
const STORE_WA     = '087884692104';                 // nomor WhatsApp (format 62..., tanpa + / 0)
const STORE_IG     = '@marstore.id';
const STORE_EMAIL  = 'halo@marstore.id';
const STORE_ALAMAT = 'Jl.Komplek Taman Asri Blok B, Tangerang';
const STORE_JAM    = 'Senin - Sabtu, 09.00 - 21.00 WIB';
// Foto banner (model memakai brand): taruh file di folder img/ lalu namai hero.jpg,
// ATAU isi dengan link gambar, misal 'https://i.pinimg.com/....jpg'
const HERO_IMAGE   = 'img/hero.jpg';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }

function cek_login() {
    if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
}

// ===== GAMBAR: bisa file upload (folder uploads/) atau link http(s) =====
function is_url($g) { return (bool)preg_match('#^https?://#i', (string)$g); }
function foto_src($g) { return is_url($g) ? $g : 'uploads/' . $g; }
function hapus_lokal($g) {
    if ($g && !is_url($g) && file_exists(__DIR__ . '/uploads/' . $g)) unlink(__DIR__ . '/uploads/' . $g);
}

function upload_gambar($file, &$err = '') {
    if ($file['error'] !== UPLOAD_ERR_OK) { $err = 'Upload gagal.'; return ''; }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) { $err = 'Format gambar harus JPG, PNG, atau WEBP.'; return ''; }
    if ($file['size'] > 3 * 1024 * 1024) { $err = 'Ukuran gambar maksimal 3 MB.'; return ''; }
    $nama = uniqid('p_') . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $nama)) { $err = 'Gagal menyimpan gambar.'; return ''; }
    return $nama;
}

// Prioritas: file upload > link gambar > gambar lama
function proses_gambar($file, $url, $lama, &$err = '') {
    $url = trim((string)$url);
    if (isset($file) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $baru = upload_gambar($file, $err);
        if ($err) return $lama;
        hapus_lokal($lama);
        return $baru;
    }
    if ($url !== '') {
        if (!is_url($url) || !filter_var($url, FILTER_VALIDATE_URL) || strlen($url) > 500) {
            $err = 'Link gambar tidak valid (harus diawali http/https, maks 500 karakter).';
            return $lama;
        }
        if ($url !== $lama) hapus_lokal($lama);
        return $url;
    }
    return $lama;
}

function hero_foto() {
    if (is_url(HERO_IMAGE)) return HERO_IMAGE;
    return file_exists(__DIR__ . '/' . HERO_IMAGE) ? HERO_IMAGE : '';
}
function wa_link($pesan) { return 'https://wa.me/' . STORE_WA . '?text=' . rawurlencode($pesan); }
