<?php
$jml_antrean   = $db->countWhere("servis", ['status' => 'Antrean']);
$jml_dicek     = $db->countWhere("servis", ['status' => 'Pengecekan']);
$jml_dikerjakan= $db->countWhere("servis", ['status' => 'Dikerjakan']);
$jml_selesai   = $db->countWhere("servis", ['status' => 'Selesai']);
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <h1 class="mb-0 fs-3">Dashboard Teknisi</h1>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-3">
          <div class="small-box text-bg-secondary">
            <div class="inner"><h3><?= $jml_antrean ?></h3><p>Antrean Masuk</p></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="small-box text-bg-warning">
            <div class="inner"><h3><?= $jml_dicek ?></h3><p>Pengecekan</p></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="small-box text-bg-primary">
            <div class="inner"><h3><?= $jml_dikerjakan ?></h3><p>Sedang Dikerjakan</p></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="small-box text-bg-success">
            <div class="inner"><h3><?= $jml_selesai ?></h3><p>Selesai</p></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>