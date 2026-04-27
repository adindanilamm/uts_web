<?php
// update_kategori.php
require 'koneksi.php';
header('Content-Type: application/json');

$id            = (int)($_POST['id'] ?? 0);
$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$keterangan    = trim($_POST['keterangan'] ?? '');

if ($id <= 0 || $nama_kategori === '') {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

// Cek nama unik (kecuali milik record ini)
$cek = $koneksi->prepare("SELECT id FROM kategori_artikel WHERE nama_kategori = ? AND id != ?");
$cek->bind_param('si', $nama_kategori, $id);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Nama kategori sudah digunakan']);
    exit;
}
$cek->close();

$stmt = $koneksi->prepare("UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id = ?");
$stmt->bind_param('ssi', $nama_kategori, $keterangan, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil diperbarui']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal update: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
