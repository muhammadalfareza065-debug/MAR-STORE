<?php
require 'config.php';
cek_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$p) { header('Location: admin.php'); exit; }
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lama = $p['gambar'];
    $p['nama'] = trim($_POST['nama']); $p['kategori'] = $_POST['kategori'];
    $p['harga'] = (int)$_POST['harga']; $p['stok'] = (int)$_POST['stok']; $p['deskripsi'] = trim($_POST['deskripsi']);
    if (!in_array($p['kategori'], ['Baju', 'Jaket', 'Celana'])) $err = 'Kategori tidak valid.';
    $gambar = proses_gambar($_FILES['gambar'] ?? null, $_POST['gambar_url'] ?? '', $lama, $err);
    if (!$err) {
        $stmt = mysqli_prepare($conn, "UPDATE produk SET nama=?,kategori=?,harga=?,stok=?,deskripsi=?,gambar=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, 'ssiissi', $p['nama'], $p['kategori'], $p['harga'], $p['stok'], $p['deskripsi'], $gambar, $id);
        mysqli_stmt_execute($stmt);
        header('Location: admin.php?msg=' . urlencode('Produk berhasil diperbarui.')); exit;
    }
}
$judul = 'Edit Produk'; $halaman = 'admin'; $judul_form = 'EDIT PRODUK';
include 'header.php'; include '_form.php'; include 'footer.php';
