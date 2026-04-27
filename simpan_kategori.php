<?php
// simpan_kategori.php
require 'koneksi.php';
header('Content-Type: application/json');

$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$keterangan    = trim($_POST['keterangan'] ?? '');

if ($nama_kategori === '') {
    echo json_encode(['status' => 'error', 'message' => 'Nama kategori wajib diisi']);
    exit;
}

// Cek nama unik
$cek = $koneksi->prepare("SELECT id FROM kategori_artikel WHERE nama_kategori = ?");
$cek->bind_param('s', $nama_kategori);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Nama kategori sudah digunakan']);
    exit;
}
$cek->close();

$stmt = $koneksi->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
$stmt->bind_param('ss', $nama_kategori, $keterangan);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
