<?php
require 'config.php';
$judul = 'Home'; $halaman = 'home';

$kategori = $_GET['kategori'] ?? '';
$stok     = $_GET['stok'] ?? '';
$harga    = $_GET['harga'] ?? '';
$q        = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM produk WHERE 1=1";
$params = []; $types = '';
if (in_array($kategori, ['Baju', 'Jaket', 'Celana'])) { $sql .= " AND kategori=?"; $params[] = $kategori; $types .= 's'; }
if ($stok === 'ada') { $sql .= " AND stok>0"; }
if ($q !== '') { $sql .= " AND nama LIKE ?"; $params[] = "%$q%"; $types .= 's'; }
if ($harga === '1') $sql .= " AND harga < 150000";
elseif ($harga === '2') $sql .= " AND harga BETWEEN 150000 AND 200000";
elseif ($harga === '3') $sql .= " AND harga > 200000";
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($params) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_num_rows($hasil);
$foto_hero = hero_foto();

include 'header.php';
?>
<!-- ===== HERO ===== -->
<section class="hero <?= $foto_hero ? '' : 'nofoto' ?>" <?= $foto_hero ? 'style="background-image:url(\'' . e($foto_hero) . '\')"' : '' ?>>
  <div class="hero-in">
    <small>NEW COLLECTION <?= date('Y') ?></small>
    <h2>Wear Your<br>Own Story.</h2>
    <p>Streetwear pilihan dari MAR STORE. Baju, jaket, dan celana dengan potongan modern dan bahan nyaman untuk gaya sehari-hari kamu.</p>
    <div class="hero-btn">
      <a class="btn-w" href="#produk">BELANJA SEKARANG</a>
      <a class="btn-o" href="about.php">TENTANG KAMI</a>
    </div>
  </div>
</section>

<div class="marq"><div>
  <?php for ($i = 0; $i < 8; $i++): ?><span>FREE ONGKIR &nbsp;•&nbsp; BAHAN PREMIUM &nbsp;•&nbsp; LIMITED STOCK &nbsp;•&nbsp; NEW ARRIVALS &nbsp;•&nbsp; </span><?php endfor; ?>
</div></div>

<!-- ===== PRODUK ===== -->
<div class="page-title" id="produk">
  <h1><?= $kategori ? strtoupper(e($kategori)) : 'ALL PRODUCTS' ?></h1>
  <span><?= $jumlah ?> produk</span>
</div>

<div class="shop">
  <aside class="side">
    <form method="get" id="f" action="index.php#produk">
      <div class="box">
        <input class="cari" type="text" name="q" placeholder="CARI PRODUK..." value="<?= e($q) ?>">
      </div>
      <div class="box">
        <h4>AVAILABILITY</h4>
        <label><input type="radio" name="stok" value="" <?= $stok === '' ? 'checked' : '' ?> onchange="f.submit()"> All</label>
        <label><input type="radio" name="stok" value="ada" <?= $stok === 'ada' ? 'checked' : '' ?> onchange="f.submit()"> In Stock</label>
      </div>
      <div class="box">
        <h4>CATEGORY</h4>
        <label><input type="radio" name="kategori" value="" <?= $kategori === '' ? 'checked' : '' ?> onchange="f.submit()"> Semua</label>
        <?php foreach (['Baju', 'Jaket', 'Celana'] as $k): ?>
          <label><input type="radio" name="kategori" value="<?= $k ?>" <?= $kategori === $k ? 'checked' : '' ?> onchange="f.submit()"> <?= $k ?></label>
        <?php endforeach; ?>
      </div>
      <div class="box">
        <h4>PRICE</h4>
        <label><input type="radio" name="harga" value="" <?= $harga === '' ? 'checked' : '' ?> onchange="f.submit()"> Semua harga</label>
        <label><input type="radio" name="harga" value="1" <?= $harga === '1' ? 'checked' : '' ?> onchange="f.submit()"> Under Rp 150.000</label>
        <label><input type="radio" name="harga" value="2" <?= $harga === '2' ? 'checked' : '' ?> onchange="f.submit()"> Rp 150.000 - 200.000</label>
        <label><input type="radio" name="harga" value="3" <?= $harga === '3' ? 'checked' : '' ?> onchange="f.submit()"> Rp 200.000 +</label>
      </div>
      <a class="reset" href="index.php#produk">RESET FILTER</a>
    </form>
  </aside>

  <main class="products">
    <?php if ($jumlah === 0): ?>
      <div class="empty">Produk tidak ditemukan.</div>
    <?php else: ?>
    <div class="grid">
      <?php while ($p = mysqli_fetch_assoc($hasil)): $s = (int)$p['stok']; ?>
        <a class="item <?= $s === 0 ? 'soldout' : '' ?>" href="produk.php?id=<?= $p['id'] ?>">
          <div class="pic">
            <?php if ($s === 0): ?><span class="badge dark">SOLD OUT</span>
            <?php elseif ($s <= 5): ?><span class="badge">LOW STOCK</span><?php endif; ?>
            <?php if ($p['gambar']): ?>
              <img src="<?= e(foto_src($p['gambar'])) ?>" alt="<?= e($p['nama']) ?>" loading="lazy" referrerpolicy="no-referrer">
            <?php else: ?>
              <div class="noimg"><?= e(strtoupper($p['kategori'])) ?></div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3><?= e($p['nama']) ?></h3>
            <p class="price"><?= rupiah($p['harga']) ?></p>
            <p class="stk <?= $s > 0 ? 'ok' : 'no' ?>"><?= $s > 0 ? "Stok tersedia: $s" : 'Stok habis' ?></p>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </main>
</div>

<!-- ===== ABOUT TEASER ===== -->
<section class="teaser">
  <div>
    <small>TENTANG KAMI</small>
    <h2>Dibuat untuk kamu yang berani tampil beda.</h2>
    <p>MAR STORE hadir dengan koleksi streetwear yang nyaman, kuat, dan terjangkau. Kenali cerita kami lebih dekat.</p>
    <a class="btn-w" href="about.php">BACA SELENGKAPNYA</a>
  </div>
</section>
<?php include 'footer.php'; ?>
