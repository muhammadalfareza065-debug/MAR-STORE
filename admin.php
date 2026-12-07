<?php
require 'config.php';
cek_login();
$judul = 'Kelola Produk'; $halaman = 'admin';

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*), COALESCE(SUM(stok>0),0), COALESCE(SUM(stok=0),0) FROM produk"));
$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
$notif = $_GET['msg'] ?? '';
include 'header.php';
?>
<main class="wrap">
  <div class="head-row">
    <h2>KELOLA PRODUK</h2>
    <a class="btn" href="tambah.php">+ TAMBAH PRODUK</a>
  </div>

  <?php if ($notif): ?><div class="alert ok"><?= e($notif) ?></div><?php endif; ?>

  <div class="stats">
    <div class="stat"><b><?= $total[0] ?></b><span>Total Produk</span></div>
    <div class="stat"><b><?= $total[1] ?></b><span>Tersedia</span></div>
    <div class="stat"><b><?= $total[2] ?></b><span>Habis</span></div>
  </div>

  <div class="table-box">
    <table>
      <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php $no = 1; while ($p = mysqli_fetch_assoc($data)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td class="mini">
            <?php if ($p['gambar']): ?><img src="<?= e(foto_src($p['gambar'])) ?>" alt="" referrerpolicy="no-referrer"><?php else: ?><span>-</span><?php endif; ?>
          </td>
          <td><?= e($p['nama']) ?></td>
          <td><?= e($p['kategori']) ?></td>
          <td><?= rupiah($p['harga']) ?></td>
          <td><span class="stk <?= $p['stok'] > 0 ? 'ok' : 'no' ?>"><?= $p['stok'] > 0 ? (int)$p['stok'] : 'Habis' ?></span></td>
          <td class="aksi">
            <a class="btn-s edit" href="edit.php?id=<?= $p['id'] ?>">EDIT</a>
            <form method="post" action="hapus.php" onsubmit="return confirm('Hapus produk ini?')">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button class="btn-s del" type="submit">HAPUS</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</main>
<?php include 'footer.php'; ?>
