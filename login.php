<?php
require 'config.php';
if (!empty($_SESSION['admin'])) { header('Location: admin.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['username'] === ADMIN_USER && $_POST['password'] === ADMIN_PASS) {
        $_SESSION['admin'] = true;
        header('Location: admin.php'); exit;
    }
    $err = 'Username atau password salah.';
}
$judul = 'Login Admin'; $halaman = 'login';
include 'header.php';
?>
<main class="wrap narrow">
  <form class="panel" method="post">
    <h2>LOGIN ADMIN</h2>
    <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
    <label>Username</label>
    <input type="text" name="username" required autofocus>
    <label>Password</label>
    <input type="password" name="password" required>
    <button class="btn" type="submit">MASUK</button>
    <p class="hint">Demo: <b>admin</b> / <b>admin123</b></p>
  </form>
</main>
<?php include 'footer.php'; ?>
