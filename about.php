<?php
require 'config.php';
$judul = 'About'; $halaman = 'about';
$st = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*), COALESCE(SUM(stok>0),0) FROM produk"));
include 'header.php';
?>
<section class="a-hero">
  <small>ABOUT US</small>
  <h1>Lebih dari sekadar pakaian.</h1>
  <p>MAR STORE lahir dari kecintaan pada fashion jalanan: simpel, nyaman, dan penuh karakter.</p>
</section>

<section class="a-wrap a-story">
  <div>
    <h2>CERITA KAMI</h2>
    <p>MAR STORE dimulai dari satu ide sederhana: semua orang berhak tampil percaya diri tanpa harus menguras dompet. Kami memilih setiap baju, jaket, dan celana dengan teliti, mulai dari bahan, jahitan, sampai potongannya, supaya nyaman dipakai seharian.</p>
    <p>Kami percaya gaya itu personal. Karena itu koleksi kami dibuat fleksibel: mudah dipadukan, cocok untuk kuliah, nongkrong, sampai acara santai bersama teman.</p>
  </div>
  <div class="a-stats">
    <div><b><?= (int)$st[0] ?></b><span>Produk di katalog</span></div>
    <div><b><?= (int)$st[1] ?></b><span>Produk tersedia</span></div>
    <div><b>3</b><span>Kategori utama</span></div>
  </div>
</section>

<section class="a-wrap">
  <h2>KENAPA MAR STORE?</h2>
  <div class="a-vals">
    <div><i>01</i><h3>BAHAN PREMIUM</h3><p>Bahan dipilih yang adem, tebal, dan awet sehingga tetap nyaman setelah dicuci berkali-kali.</p></div>
    <div><i>02</i><h3>HARGA BERSAHABAT</h3><p>Kualitas bagus tidak harus mahal. Harga kami dibuat terjangkau untuk anak muda dan mahasiswa.</p></div>
    <div><i>03</i><h3>STOK TRANSPARAN</h3><p>Ketersediaan produk tampil langsung di website, jadi kamu tahu mana yang masih ada dan mana yang habis.</p></div>
    <div><i>04</i><h3>PESAN MUDAH</h3><p>Cukup klik tombol WhatsApp di halaman produk, pesanan langsung terkirim ke kami.</p></div>
  </div>
</section>

<section class="a-wrap">
  <h2>PERTANYAAN UMUM</h2>
  <div class="faq">
    <details><summary>Bagaimana cara memesan?</summary><p>Pilih produk di katalog, buka halaman detailnya, lalu klik tombol "Pesan via WhatsApp". Pesan otomatis terisi dan tinggal kamu kirim.</p></details>
    <details><summary>Bagaimana cara tahu stok masih ada?</summary><p>Setiap produk menampilkan status stok. Hijau berarti tersedia, badge LOW STOCK berarti hampir habis, dan SOLD OUT berarti sedang kosong.</p></details>
    <details><summary>Apakah bisa kirim ke luar kota?</summary><p>Bisa. Kami melayani pengiriman ke seluruh Indonesia lewat ekspedisi pilihan kamu.</p></details>
    <details><summary>Bagaimana kalau ukuran tidak pas?</summary><p>Hubungi kami lewat WhatsApp, tim kami siap membantu proses penukaran ukuran sesuai ketentuan.</p></details>
  </div>
</section>

<section class="a-wrap a-contact">
  <div><h5>ALAMAT</h5><p><?= e(STORE_ALAMAT) ?></p></div>
  <div><h5>JAM BUKA</h5><p><?= e(STORE_JAM) ?></p></div>
  <div><h5>HUBUNGI KAMI</h5><p><?= e(STORE_IG) ?><br><?= e(STORE_EMAIL) ?></p></div>
  <div><a class="btn" target="_blank" rel="noopener" href="<?= e(wa_link('Halo MAR STORE!')) ?>">CHAT WHATSAPP</a></div>
</section>
<?php include 'footer.php'; ?>
