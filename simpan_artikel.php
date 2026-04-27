<?php
// simpan_artikel.php - Menyimpan data artikel baru
require 'koneksi.php';
header('Content-Type: application/json');

$id_penulis  = (int)($_POST['id_penulis'] ?? 0);
$id_kategori = (int)($_POST['id_kategori'] ?? 0);
$judul       = trim($_POST['judul'] ?? '');
$isi         = trim($_POST['isi'] ?? '');

if ($id_penulis <= 0 || $id_kategori <= 0 || $judul === '' || $isi === '') {
    echo json_encode(['status' => 'error', 'message' => 'Semua field wajib diisi']);
    exit;
}

// Validasi upload gambar (wajib)
if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'message' => 'Gambar artikel wajib diupload']);
    exit;
}

$file = $_FILES['gambar'];

// Validasi ukuran maks 2 MB
if ($file['size'] > 2 * 1024 * 1024) {
    echo json_encode(['status' => 'error', 'message' => 'Ukuran file maksimal 2 MB']);
    exit;
}

// Validasi tipe menggunakan finfo
$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$mimeIzinkan = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];

if (!array_key_exists($mimeType, $mimeIzinkan)) {
    echo json_encode(['status' => 'error', 'message' => 'Format file harus JPG, PNG, atau GIF']);
    exit;
}

$ekstensi = $mimeIzinkan[$mimeType];
$nama_gambar = uniqid('artikel_', true) . '.' . $ekstensi;
$tujuan = 'uploads_artikel/' . $nama_gambar;

if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
    echo json_encode(['status' => 'error', 'message' => 'Gagal upload gambar']);
    exit;
}

// Generate hari_tanggal sesuai format yang diminta
date_default_timezone_set('Asia/Jakarta');
$hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan = [
    1=>'Januari', 2=>'Februari', 3=>'Maret',
    4=>'April',   5=>'Mei',      6=>'Juni',
    7=>'Juli',    8=>'Agustus',  9=>'September',
    10=>'Oktober',11=>'November',12=>'Desember'
];

$sekarang     = new DateTime();
$nama_hari    = $hari[$sekarang->format('w')];
$tanggal      = $sekarang->format('j');
$nama_bulan   = $bulan[(int)$sekarang->format('n')];
$tahun        = $sekarang->format('Y');
$jam          = $sekarang->format('H:i');
$hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";

// Insert ke database
$stmt = $koneksi->prepare(
    "INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal)
     VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param('iissss', $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $hari_tanggal);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Artikel berhasil ditambahkan']);
} else {
    if (file_exists($tujuan)) unlink($tujuan);
    echo json_encode(['status' => 'error', 'message' => 'Gagal simpan: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
