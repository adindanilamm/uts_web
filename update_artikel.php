<?php
// update_artikel.php
require 'koneksi.php';
header('Content-Type: application/json');

$id          = (int)($_POST['id'] ?? 0);
$id_penulis  = (int)($_POST['id_penulis'] ?? 0);
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$judul       = trim($_POST['judul'] ?? '');
$isi         = trim($_POST['isi'] ?? '');

if ($id <= 0 || $id_penulis <= 0 || $id_kategori <= 0 || $judul === '' || $isi === '') {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

// Ambil gambar lama
$stmt = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$lama = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$lama) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    exit;
}

$nama_gambar = $lama['gambar'];

// Proses upload gambar baru jika ada
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['gambar'];

    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 2 MB']);
        exit;
    }

    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $mimeIzinkan = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];

    if (!array_key_exists($mimeType, $mimeIzinkan)) {
        echo json_encode(['status' => 'error', 'message' => 'Format file harus JPG, PNG, atau GIF']);
        exit;
    }

    $ekstensi        = $mimeIzinkan[$mimeType];
    $nama_gambar_baru = uniqid('artikel_', true) . '.' . $ekstensi;
    $tujuan           = 'uploads_artikel/' . $nama_gambar_baru;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal upload gambar']);
        exit;
    }

    // Hapus gambar lama
    if (file_exists('uploads_artikel/' . $nama_gambar)) {
        unlink('uploads_artikel/' . $nama_gambar);
    }
    $nama_gambar = $nama_gambar_baru;
}

$stmt = $koneksi->prepare(
    "UPDATE artikel SET id_penulis = ?, id_kategori = ?, judul = ?, isi = ?, gambar = ? WHERE id = ?"
);
$stmt->bind_param('iisssi', $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Artikel berhasil diperbarui']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal update: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
