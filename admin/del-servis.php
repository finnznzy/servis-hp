<?php
$id = $_GET['id'] ?? '';
if (!empty($id)) {
    $db->del("servis", ['id' => $id]);
    echo "<script>window.location.assign('./?page=servis');</script>";
}