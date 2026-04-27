<?php
// hapus_kategori.php
require 'koneksi.php';
header('Content-Type: application/json');

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'ID tidak valid']);
    exit;
}

// Cek apakah kategori masih digunakan oleh artikel
$cek = $koneksi->prepare("SELECT COUNT(*) AS jml FROM artikel WHERE id_kategori = ?");
$cek->bind_param('i', $id);
$cek->execute();
$jumlah = $cek->get_result()->fetch_assoc()['jml'];
$cek->close();

if ($jumlah > 0) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Kategori tidak dapat dihapus karena masih memiliki ' . $jumlah . ' artikel'
    ]);
    exit;
}

$stmt = $koneksi->prepare("DELETE FROM kategori_artikel WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus']);
}

$stmt->close();
$koneksi->close();
