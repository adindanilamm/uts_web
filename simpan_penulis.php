<?php
// simpan_penulis.php - Menyimpan data penulis baru
require 'koneksi.php';
header('Content-Type: application/json');

// Ambil dan sanitasi input
$nama_depan    = trim($_POST['nama_depan'] ?? '');
$nama_belakang = trim($_POST['nama_belakang'] ?? '');
$user_name     = trim($_POST['user_name'] ?? '');
$password_raw  = $_POST['password'] ?? '';

// Validasi input wajib
if ($nama_depan === '' || $nama_belakang === '' || $user_name === '' || $password_raw === '') {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi']);
    exit;
}

// Cek username unik
$cek = $koneksi->prepare("SELECT id FROM penulis WHERE user_name = ?");
$cek->bind_param('s', $user_name);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Username sudah digunakan']);
    exit;
}
$cek->close();

// Default foto
$nama_foto = 'default.png';

// Proses upload foto jika ada
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['foto'];

    // Validasi ukuran (2 MB = 2 * 1024 * 1024 bytes)
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 2 MB']);
        exit;
    }

    // Validasi tipe file menggunakan finfo (bukan dari $_FILES['foto']['type'])
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $mimeIzinkan = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];

    if (!array_key_exists($mimeType, $mimeIzinkan)) {
        echo json_encode(['status' => 'error', 'message' => 'Format file harus JPG, PNG, atau GIF']);
        exit;
    }

    // Generate nama file unik
    $ekstensi  = $mimeIzinkan[$mimeType];
    $nama_foto = uniqid('penulis_', true) . '.' . $ekstensi;
    $tujuan    = 'uploads_penulis/' . $nama_foto;

    if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
        echo json_encode(['status' => 'error', 'message' => 'Gagal upload foto']);
        exit;
    }
}

// Hash password menggunakan PASSWORD_BCRYPT
$password_hash = password_hash($password_raw, PASSWORD_BCRYPT);

// Insert dengan prepared statement
$stmt = $koneksi->prepare(
    "INSERT INTO penulis (nama_depan, nama_belakang, user_name, password, foto) VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param('sssss', $nama_depan, $nama_belakang, $user_name, $password_hash, $nama_foto);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Data penulis berhasil ditambahkan']);
} else {
    // Hapus file yang sudah terupload jika gagal simpan ke database
    if ($nama_foto !== 'default.png' && file_exists('uploads_penulis/' . $nama_foto)) {
        unlink('uploads_penulis/' . $nama_foto);
    }
    echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
