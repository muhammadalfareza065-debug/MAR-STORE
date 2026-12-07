<?php
require 'config.php';
cek_login();
$err = '';
$p = ['nama' => '', 'kategori' => 'Baju', 'harga' => '', 'stok' => '', 'deskripsi' => '', 'gambar' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = array_merge($p, [
        'nama' => trim($_POST['nama']), 'kategori' => $_POST['kategori'],
        'harga' => (int)$_POST['harga'], 'stok' => (int)$_POST['stok'], 'deskripsi' => trim($_POST['deskripsi']),
    ]);
    if (!in_array($p['kategori'], ['Baju', 'Jaket', 'Celana'])) $err = 'Kategori tidak valid.';
    $gambar = proses_gambar($_FILES['gambar'] ?? null, $_POST['gambar_url'] ?? '', '', $err);
    if (!$err) {
        $stmt = mysqli_prepare($conn, "INSERT INTO produk (nama,kategori,harga,stok,deskripsi,gambar) VALUES (?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'ssiiss', $p['nama'], $p['kategori'], $p['harga'], $p['stok'], $p['deskripsi'], $gambar);
        mysqli_stmt_execute($stmt);
        header('Location: admin.php?msg=' . urlencode('Produk berhasil ditambahkan.')); exit;
    }
}
$judul = 'Tambah Produk'; $halaman = 'admin'; $judul_form = 'TAMBAH PRODUK';
include 'header.php'; include '_form.php'; include 'footer.php';
