<?php
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'servis':
        require_once 'servis.php';
        break;

    case 'tambah-servis':
        require_once 'form-servis.php';
        break;

    case 'hapus-servis':
        require_once 'del-servis.php';
        break;

    default:
        require_once 'dashboard.php';
        break;
        
    case 'users':
        require_once 'users.php';
        break;
}