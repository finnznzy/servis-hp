<?php
$id = $_GET['id'] ?? '';
$data = [];

if (!empty($id)) {
    $data = $db->get("servis", ['id' => $id]);
}

if ($_POST['csimpan']) {
    $nama      = $_POST['tnama'];
    $no_wa     = $_POST['twa'];
    $tipe_hp   = $_POST['ttipe'];
    $keluhan   = $_POST['tkeluhan'];
    $biaya     = (int)$_POST['tbiaya'];
    $status_bayar = $_POST['tstatus_bayar'] ?? 'Belum Bayar';
    $status    = $_POST['tstatus'];

    if (empty($id)) {
        $kode_resi = "SRV-" . date("Ymd") . rand(10, 99);
        $db->insert("servis", [
            'kode_resi'      => $kode_resi,
            'user_pelanggan' => 'walk-in',
            'nama_pelanggan' => $nama,
            'no_wa'          => $no_wa,
            'tipe_hp'        => $tipe_hp,
            'keluhan'        => $keluhan,
            'biaya'          => $biaya,
            'status_bayar'   => $status_bayar,
            'status'         => $status,
            'waktu_masuk'    => date("Y-m-d H:i:s")
        ]);
    } else {
        $db->save("servis", [
            'nama_pelanggan' => $nama,
            'no_wa'          => $no_wa,
            'tipe_hp'        => $tipe_hp,
            'keluhan'        => $keluhan,
            'biaya'          => $biaya,
            'status_bayar'   => $status_bayar,
            'status'         => $status,
        ], ['id' => $id]);
    }

    echo "<script>window.location.assign('./?page=servis&pesan=sukses');</script>";
}
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3"><?= empty($id) ? 'Input Servis Baru' : 'Update  & Status (' . $data['kode_resi'] . ')' ?></h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <form action="" method="post">
            <div class="mb-3">
              <label class="form-label">Nama Pelanggan</label>
              <input type="text" name="tnama" class="form-control" value="<?= $data['nama_pelanggan'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">No. WhatsApp</label>
              <input type="text" name="twa" class="form-control" value="<?= $data['no_wa'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Merek & Tipe HP</label>
              <input type="text" name="ttipe" class="form-control" value="<?= $data['tipe_hp'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Keluhan Awal</label>
              <textarea name="tkeluhan" class="form-control" required><?= $data['keluhan'] ?? '' ?></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label">Estimasi / Total Biaya (Rp)</label>
              <input type="number" name="tbiaya" class="form-control" value="<?= $data['biaya'] ?? 0 ?>">
            </div>
            <div class="mb-3">
             <label class="form-label">Status Pembayaran</label>
             <select name="tstatus_bayar" class="form-select">
              <?php
            $bayar_list = ['Belum Bayar', 'Lunas'];
            $bayar_aktif = $data['status_bayar'] ?? 'Belum Bayar';
            foreach ($bayar_list as $by) {
           $sel = ($bayar_aktif === $by) ? 'selected' : '';
            echo "<option value='$by' $sel>$by</option>";
              }
              ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Status Pengerjaan</label>
              <select name="tstatus" class="form-select">
                <?php
                $statuses = ['Antrean', 'Pengecekan', 'Dikerjakan', 'Selesai'];
                foreach ($statuses as $st) {
                    $sel = (($data['status'] ?? '') == $st) ? 'selected' : '';
                    echo "<option value='$st' $sel>$st</option>";
                }
                ?>
              </select>
            </div>
            <input type="submit" name="csimpan" class="btn btn-success" value="Simpan">
            <a href="./?page=servis" class="btn btn-secondary">Kembali</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>