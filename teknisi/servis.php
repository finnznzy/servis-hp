<script>
function konfirmasi(id) {
  if (confirm("Yakin data servis ini akan dihapus?")) {
    window.location.assign("./?page=hapus-servis&id=" + id);
  }
}
</script>
<?php
$tcari = $_POST['tcari'] ?? '';
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Data Servis HP</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Unit Masuk</h3>
        </div>
        <div class="card-body">
          <div class="d-flex gap-2 mb-3">
            <!-- <a href="./?page=tambah-servis" class="btn btn-primary">Tambah Servis</a> -->
            <form method="post" action="" class="d-flex gap-2">
              <input type="text" name="tcari" class="form-control" placeholder="Cari resi / tipe HP..." value="<?= htmlspecialchars($tcari) ?>">
              <input type="submit" name="ccari" class="btn btn-secondary" value="Cari">
            </form>
          </div>

          <?php if (($_GET['pesan'] ?? '') == "sukses"): ?>
            <div class="alert alert-success py-1">Data servis berhasil disimpan.</div>
          <?php endif; ?>

          <div class="table-responsive">
            <table class="table table-striped table-hover">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Kode Resi</th>
                  <th>Pelanggan</th>
                  <th>Tipe HP</th>
                  <th>Keluhan</th>
                  <th>Biaya</th>
                  <th>Status</th>
                  <th>Opsi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (!empty($tcari)) {
                    $data = $db->sql("SELECT * FROM servis WHERE kode_resi LIKE '%$tcari%' OR tipe_hp LIKE '%$tcari%' OR nama_pelanggan LIKE '%$tcari%' ORDER BY id DESC");
                } else {
                    $data = $db->show("servis");
                }
                $n = 0;
                foreach ($data as $d) {
                    $n++;
                    $biaya = "Rp " . number_format($d['biaya'], 0, ',', '.');
                    $bayar = $d['status_bayar'] ?? 'Belum Bayar';
                    $badge_bayar = ($bayar === 'Lunas') ? 'text-bg-success' : 'text-bg-warning text-dark';
                    echo "<tr>
                       <td>$n</td>
                       <td><b>{$d['kode_resi']}</b></td>
                       <td>{$d['nama_pelanggan']}<br><small class='text-muted'>{$d['no_wa']}</small></td>
                       <td>{$d['tipe_hp']}</td>
                       <td>{$d['keluhan']}</td>
                       <td>$biaya<br><span class='badge $badge_bayar mt-1'>$bayar</span></td>
                       <td><span class='badge text-bg-info'>{$d['status']}</span></td>
                       <td>
                         <a href='./?page=tambah-servis&id={$d['id']}' class='btn btn-warning btn-sm'>Update</a>
                         <a href='javascript:konfirmasi({$d['id']})' class='btn btn-danger btn-sm'>Hapus</a>
                       </td>
                    </tr>";
                }
                if ($n == 0) {
                    echo "<tr><td colspan='8' class='text-center text-danger'>Data tidak ditemukan.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
