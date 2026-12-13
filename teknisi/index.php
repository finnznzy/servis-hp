<?php
error_reporting(0);
session_start();
if (!isset($_SESSION['teknisi'])) {
    header("location: ../");
    exit;
}
date_default_timezone_set("Asia/Jakarta");

require_once '../config.php';
$db = new Database();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <title>Service HP | Panel Teknisi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="../assets/css/adminlte.css" />
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">
    <!-- Header -->
    <nav class="app-header navbar navbar-expand bg-body">
      <div class="container-fluid">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
          </li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <span class="nav-link">Halo, <b><?= $_SESSION['nama'] ?></b></span>
          </li>
          <li class="nav-item">
            <a href="../logout.php" class="btn btn-outline-danger btn-sm mt-1">Sign out</a>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
      <div class="sidebar-brand">
        <a href="./" class="brand-link">
          <img src="../assets/img/AdminLTELogo.png" alt="Logo" class="brand-image opacity-75 shadow" />
          <span class="brand-text fw-light">SERVICE HP</span>
        </a>
      </div>
      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false">
            <li class="nav-item">
              <a href="./" class="nav-link">
                <i class="nav-icon bi bi-speedometer2"></i>
                <p>Dashboard</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="./?page=servis" class="nav-link">
                <i class="nav-icon bi bi-phone"></i>
                <p>Data Servis HP</p>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>

    <!-- Konten Dinamis -->
    <?php require_once 'route.php'; ?>

    <!-- Footer -->
    <footer class="app-footer">
      <strong>Service HP &copy; 2026.</strong> Sistem Manajemen Perbaikan Ponsel.
    </footer>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/adminlte.js"></script>
</body>
</html>