<footer class="footer">
  <div class="foot-grid">
    <div>
      <div class="foot-logo">MAR STORE</div>
      <p>Fashion streetwear untuk semua gaya. Baju, jaket, dan celana dengan kualitas terbaik dan harga bersahabat.</p>
    </div>
    <div>
      <h5>MENU</h5>
      <a href="index.php#produk">Shop</a>
      <a href="index.php?kategori=Baju#produk">Baju</a>
      <a href="index.php?kategori=Jaket#produk">Jaket</a>
      <a href="index.php?kategori=Celana#produk">Celana</a>
      <a href="about.php">About</a>
    </div>
    <div>
      <h5>KONTAK</h5>
      <a href="<?= e(wa_link('Halo MAR STORE!')) ?>" target="_blank" rel="noopener">WhatsApp</a>
      <p><?= e(STORE_IG) ?></p>
      <p><?= e(STORE_EMAIL) ?></p>
      <p><?= e(STORE_ALAMAT) ?></p>
    </div>
  </div>
  <p class="copy">© <?= date('Y') ?> MAR STORE. All rights reserved.</p>
</footer>
</body>
</html>
