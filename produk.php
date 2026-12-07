<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id=?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$p = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$p) { header('Location: index.php'); exit; }

$s = (int)$p['stok'];
$rel = mysqli_prepare($conn, "SELECT * FROM produk WHERE kategori=? AND id<>? ORDER BY id DESC LIMIT 3");
mysqli_stmt_bind_param($rel, 'si', $p['kategori'], $id);
mysqli_stmt_execute($rel);
$terkait = mysqli_stmt_get_result($rel);

$pesan = "Halo MAR STORE, saya mau pesan:\n" . $p['nama'] . " (" . rupiah($p['harga']) . ")\nApakah stoknya masih ada?";
$judul = $p['nama']; $halaman = 'home';
include 'header.php';
?>
<main class="detail">
  <div class="big">
    <?php if ($p['gambar']): ?>
      <img src="<?= e(foto_src($p['gambar'])) ?>" alt="<?= e($p['nama']) ?>" referrerpolicy="no-referrer">
    <?php else: ?><div class="noimg"><?= e(strtoupper($p['kategori'])) ?></div><?php endif; ?>
  </div>
  <div class="d-info">
    <a class="back" href="index.php#produk">&larr; KEMBALI KE KATALOG</a>
    <small><?= e(strtoupper($p['kategori'])) ?></small>
    <h1><?= e($p['nama']) ?></h1>
    <p class="d-price <?= $s === 0 ? 'coret' : '' ?>"><?= rupiah($p['harga']) ?></p>
    <p class="d-stock <?= $s > 0 ? 'ok' : 'no' ?>">
      <?= $s === 0 ? '● STOK HABIS' : ($s <= 5 ? "● STOK TERBATAS - SISA $s" : "● STOK TERSEDIA - $s PCS") ?>
    </p>
    <p class="d-desc"><?= nl2br(e($p['deskripsi'])) ?></p>
    <?php if ($s > 0): ?>
      <a class="btn-wa" target="_blank" rel="noopener" href="<?= e(wa_link($pesan)) ?>">PESAN VIA WHATSAPP</a>
    <?php else: ?>
      <span class="btn-wa off">SOLD OUT</span>
    <?php endif; ?>
    <ul class="d-note">
      <li>Bahan nyaman dan berkualitas</li>
      <li>Pengiriman ke seluruh Indonesia</li>
      <li>Cek ketersediaan ukuran lewat WhatsApp</li>
    </ul>
  </div>
</main>

<?php if (mysqli_num_rows($terkait) > 0): ?>
<section class="related">
  <h2>KAMU MUNGKIN SUKA</h2>
  <div class="grid">
    <?php while ($r = mysqli_fetch_assoc($terkait)): $rs = (int)$r['stok']; ?>
      <a class="item <?= $rs === 0 ? 'soldout' : '' ?>" href="produk.php?id=<?= $r['id'] ?>">
        <div class="pic">
          <?php if ($rs === 0): ?><span class="badge dark">SOLD OUT</span><?php elseif ($rs <= 5): ?><span class="badge">LOW STOCK</span><?php endif; ?>
          <?php if ($r['gambar']): ?><img src="<?= e(foto_src($r['gambar'])) ?>" alt="" loading="lazy" referrerpolicy="no-referrer">
          <?php else: ?><div class="noimg"><?= e(strtoupper($r['kategori'])) ?></div><?php endif; ?>
        </div>
        <div class="meta"><h3><?= e($r['nama']) ?></h3><p class="price"><?= rupiah($r['harga']) ?></p></div>
      </a>
    <?php endwhile; ?>
  </div>
</section>
<?php endif; ?>
<?php include 'footer.php'; ?>
