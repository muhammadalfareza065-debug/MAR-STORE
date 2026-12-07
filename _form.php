<?php /* partial form: butuh $p (array), $err, $judul_form */ ?>
<main class="wrap narrow">
  <form class="panel" method="post" enctype="multipart/form-data">
    <h2><?= e($judul_form) ?></h2>
    <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>

    <label>Nama Produk</label>
    <input type="text" name="nama" value="<?= e($p['nama']) ?>" required>

    <label>Kategori</label>
    <select name="kategori" required>
      <?php foreach (['Baju', 'Jaket', 'Celana'] as $k): ?>
        <option value="<?= $k ?>" <?= $p['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
      <?php endforeach; ?>
    </select>

    <div class="two">
      <div><label>Harga (Rp)</label><input type="number" name="harga" min="0" value="<?= e($p['harga']) ?>" required></div>
      <div><label>Stok</label><input type="number" name="stok" min="0" value="<?= e($p['stok']) ?>" required></div>
    </div>

    <label>Deskripsi</label>
    <textarea name="deskripsi" rows="3"><?= e($p['deskripsi']) ?></textarea>

    <label>Foto Produk</label>
    <?php if (!empty($p['gambar'])): ?><img class="preview" src="<?= e(foto_src($p['gambar'])) ?>" alt="" referrerpolicy="no-referrer"><?php endif; ?>
    <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
    <small>Upload file (JPG/PNG/WEBP, maks 3MB), atau tempel link gambar di bawah.</small>
    <input type="text" name="gambar_url" placeholder="https://i.pinimg.com/....jpg" value="<?= is_url($p['gambar'] ?? '') ? e($p['gambar']) : '' ?>">

    <div class="two">
      <button class="btn" type="submit">SIMPAN</button>
      <a class="btn ghost" href="admin.php">BATAL</a>
    </div>
  </form>
</main>
