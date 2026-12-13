<?php
session_start();
error_reporting(0);
require_once 'config.php';
$db = new Database();

// Proses Login teknisi
if ($_POST['clogin']) {
    $tuser = $_POST['tuser'];
    $tpass = md5($_POST['tpass']);

    $ada = $db->countWhere("users", [
        'user' => $tuser,
        'pass' => $tpass
    ]);

    if ($ada > 0) {
        $d = $db->get("users", ['user' => $tuser]);
        $role = $d['role'];

        $_SESSION[$role] = true;
        $_SESSION['username'] = $d['user'];
        $_SESSION['nama'] = $d['nama'];
        header("location: ./$role");
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}

// Proses Cek Resi Publik
$hasil_resi = null;
if ($_POST['ccek']) {
    $resi = trim($_POST['tresi']);
    $hasil_resi = $db->get("servis", ['kode_resi' => $resi]);
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Service HP | Login & Cek Resi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="./assets/css/adminlte.css" />
</head>
<style>
  .bg-custom-login {
    background: linear-gradient(rgba(15, 23, 42, 0.65), rgba(15, 23, 42, 0.65)),
                url('./assets/img/bg-service.jpg') center center / cover no-repeat fixed;
  }
</style>
<body class="login-page bg-custom-login">
  <main class="login-box" style="width: 420px;">
    <h1 class="login-logo">
      <a href="./"><b>SERVICE</b> HP</a>
    </h1>

    <!-- Card Cek Resi Cepat -->
    <div class="card mb-3">
      <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0 fs-6"><i class="bi bi-search me-1"></i> Lacak Status Servis</h3>
      </div>
      <div class="card-body">
        <form action="" method="post">
          <div class="input-group">
            <input type="text" name="tresi" class="form-control" placeholder="Masukkan Kode Resi (cth: SRV-2026001)" value="<?= htmlspecialchars($_POST['tresi'] ?? '') ?>" required>
            <input type="submit" name="ccek" class="btn btn-primary" value="Cek">
          </div>
        </form>

        <?php if (isset($_POST['ccek'])): ?>
          <div class="mt-3 p-3 border border-secondary rounded bg-dark text-light">
            <?php if ($hasil_resi): ?>
              <div><strong>Resi:</strong> <?= $hasil_resi['kode_resi'] ?></div>
              <div><strong>Nama:</strong> <?= $hasil_resi['nama_pelanggan'] ?></div>
              <div><strong>Unit:</strong> <?= $hasil_resi['tipe_hp'] ?></div>
              <div><strong>Keluhan:</strong> <?= $hasil_resi['keluhan'] ?></div>
              <div><strong>Biaya:</strong> Rp <?= number_format($hasil_resi['biaya'], 0, ',', '.') ?></div>
        <?php
              $bayar = $hasil_resi['status_bayar'] ?? 'Belum Bayar';
              $badge_bayar = ($bayar === 'Lunas') ? 'text-bg-success' : 'text-bg-warning text-dark';
            ?>
              <div><strong>Pembayaran:</strong> <span class="badge <?= $badge_bayar ?>"><?= $bayar ?></span></div>
              <div><strong>Status:</strong> <span class="badge text-bg-info"><?= $hasil_resi['status'] ?></span></div>
            <?php else: ?>
              <span class="text-danger">Kode resi tidak ditemukan.</span>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Card Login -->
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Masuk sebagai Admin / Teknisi </p>
        <form action="" method="post">
          <div class="input-group mb-3">
            <input type="text" class="form-control" placeholder="Username" name="tuser" required />
            <div class="input-group-text"><span class="bi bi-people"></span></div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Password" name="tpass" required />
            <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
          </div>
          <div class="d-grid gap-2">
            <input type="submit" class="btn btn-success" name="clogin" value="Masuk">
          </div>
        </form>
        <div class="mt-3 text-muted small">
          contoh: <code>teknisi1</code> pw <code>12345</code> / 
          <code>Admin</code> pw <code>12345</code>
        </div>
      </div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="./assets/js/adminlte.js"></script>
</body>
</html>