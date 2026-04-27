<?php
// update_penulis.php - Update data penulis
require 'koneksi.php';
header('Content-Type: application/json');

$id            = (int)($_POST['id'] ?? 0);
$nama_depan    = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name'] ?? '');
$password_raw  = $_POST['password'] ?? '';

if ($id <= 0 || $nama_depan === '' || $nama_belakang === '' || $user_name === '') {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
    exit;
}

// Ambil data lama untuk mendapatkan nama foto lama
$stmt = $koneksi->prepare("SELECT foto, password FROM penulis WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$lama = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$lama) {
    echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan']);
    exit;
}

// Cek username unik (kecuali milik record ini)
$cek = $koneksi->prepare("SELECT id FROM penulis WHERE user_name = ? AND id != ?");
$cek->bind_param('si', $user_name, $id);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan']);
    exit;
}
$cek->close();

$nama_foto = $lama['foto'];

// Proses upload foto baru jika ada
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['foto'];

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

    $ekstensi      = $mimeIzinkan[$mimeType];
    $nama_foto_baru = uniqid('penulis_', true) . '.' . $ekstensi;
    $tujuan         = 'uploads_penulis/' . $nama_foto_baru;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal upload foto']);
        exit;
    }

    // Hapus foto lama (jangan hapus default.png)
    if ($nama_foto !== 'default.png' && file_exists('uploads_penulis/' . $nama_foto)) {
        unlink('uploads_penulis/' . $nama_foto);
    }
    $nama_foto = $nama_foto_baru;
}

// Update dengan / tanpa password
if ($password_raw !== '') {
    $password_hash = password_hash($password_raw, PASSWORD_BCRYPT);
    $stmt = $koneksi->prepare(
        "UPDATE penulis SET nama_depan = ?, nama_belakang = ?, user_name = ?, password = ?, foto = ? WHERE id = ?"
    );
    $stmt->bind_param('sssssi', $nama_depan, $nama_belakang, $user_name, $password_hash, $nama_foto, $id);
} else {
    $stmt = $koneksi->prepare(
        "UPDATE penulis SET nama_depan = ?, nama_belakang = ?, user_name = ?, foto = ? WHERE id = ?"
    );
    $stmt->bind_param('ssssi', $nama_depan, $nama_belakang, $user_name, $nama_foto, $id);
}

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Data penulis berhasil diperbarui']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Gagal update data: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
