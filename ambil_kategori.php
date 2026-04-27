<?php
// ambil_kategori.php
require 'koneksi.php';
header('Content-Type: application/json');

$result = $koneksi->query("SELECT id, nama_kategori, keterangan FROM kategori_artikel ORDER BY id DESC");
$data   = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
$koneksi->close();
