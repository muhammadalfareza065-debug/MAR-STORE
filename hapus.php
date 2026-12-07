<?php
require 'config.php';
cek_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $stmt = mysqli_prepare($conn, "SELECT gambar FROM produk WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($row) {
        hapus_lokal($row['gambar']);
        $d = mysqli_prepare($conn, "DELETE FROM produk WHERE id=?");
        mysqli_stmt_bind_param($d, 'i', $id);
        mysqli_stmt_execute($d);
    }
}
header('Location: admin.php?msg=' . urlencode('Produk berhasil dihapus.'));
