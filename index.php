<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog (CMS)</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f4f6f9; color: #333; }

        /* ===== HEADER ===== */
        header {
            background: linear-gradient(90deg, #2c3e50, #4ca1af);
            color: #fff;
            padding: 18px 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,.15);
        }
        header h1 { font-size: 22px; letter-spacing: .5px; }

        /* ===== LAYOUT ===== */
        .container { display: flex; min-height: calc(100vh - 60px); }
        nav {
            width: 240px;
            background: #2c3e50;
            color: #ecf0f1;
            padding-top: 20px;
        }
        nav ul { list-style: none; }
        nav li {
            padding: 14px 22px;
            cursor: pointer;
            border-left: 4px solid transparent;
            transition: all .2s;
        }
        nav li:hover, nav li.active {
            background: #34495e;
            border-left-color: #3498db;
        }
        main { flex: 1; padding: 25px; overflow-x: auto; }

        /* ===== TOOLBAR ===== */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }
        .toolbar h2 { color: #2c3e50; }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: .2s;
        }
        .btn-primary { background: #3498db; color: #fff; }
        .btn-primary:hover { background: #2980b9; }
        .btn-warning { background: #f39c12; color: #fff; }
        .btn-warning:hover { background: #e67e22; }
        .btn-danger  { background: #e74c3c; color: #fff; }
        .btn-danger:hover  { background: #c0392b; }
        .btn-secondary { background: #95a5a6; color: #fff; }
        .btn-secondary:hover { background: #7f8c8d; }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            border-radius: 6px;
            overflow: hidden;
        }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #eee; vertical-align: middle; }
        th { background: #34495e; color: #fff; font-weight: 600; font-size: 14px; }
        tr:hover { background: #f9fafc; }
        td img.thumb {
            width: 50px; height: 50px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }
        td img.thumb-art {
            width: 70px; height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }

        /* ===== MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: #fff;
            width: 480px;
            max-width: 95%;
            max-height: 90vh;
            overflow-y: auto;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,.25);
            animation: pop .2s ease;
        }
        @keyframes pop { from {transform:scale(.9);opacity:0} to {transform:scale(1);opacity:1} }
        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-header h3 { color: #2c3e50; }
        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }
        .close-btn:hover { color: #333; }
        .modal-body { padding: 20px; }
        .modal-footer {
            padding: 14px 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* ===== FORM ===== */
        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52,152,219,.15);
        }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .preview-img {
            margin-top: 8px;
            max-width: 120px;
            max-height: 120px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        /* ===== CONFIRM MODAL ===== */
        .confirm-box { width: 380px; padding: 25px; text-align: center; }
        .confirm-box .icon {
            font-size: 48px;
            color: #e74c3c;
            margin-bottom: 12px;
        }
        .confirm-box p { margin-bottom: 18px; color: #555; }

        /* ===== TOAST ===== */
        .toast {
            position: fixed;
            bottom: 25px;
            right: 25px;
            padding: 12px 20px;
            border-radius: 4px;
            color: #fff;
            font-size: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,.2);
            z-index: 2000;
            opacity: 0;
            transform: translateX(100%);
            transition: .3s;
        }
        .toast.show { opacity: 1; transform: translateX(0); }
        .toast.success { background: #27ae60; }
        .toast.error   { background: #e74c3c; }

        .empty { text-align: center; padding: 30px; color: #999; }
    </style>
</head>
<body>

<header>
    <h1>📝 Sistem Manajemen Blog (CMS)</h1>
</header>

<div class="container">
    <nav>
        <ul>
            <li class="menu-item active" data-menu="penulis">👤 Kelola Penulis</li>
            <li class="menu-item" data-menu="artikel">📰 Kelola Artikel</li>
            <li class="menu-item" data-menu="kategori">🏷️ Kelola Kategori Artikel</li>
        </ul>
    </nav>

    <main id="content"><!-- content will be rendered by JS --></main>
</div>

<!-- Modal Form -->
<div class="modal-overlay" id="modalForm">
    <div class="modal">
        <div class="modal-header">
            <h3 id="modalTitle">Form</h3>
            <button class="close-btn" onclick="closeModal('modalForm')">&times;</button>
        </div>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal('modalForm')">Batal</button>
            <button class="btn btn-primary" id="btnSave">Simpan</button>
        </div>
    </div>
</div>

<!-- Modal Confirm -->
<div class="modal-overlay" id="modalConfirm">
    <div class="modal confirm-box">
        <div class="icon">⚠️</div>
        <h3>Konfirmasi Hapus</h3>
        <p id="confirmMessage">Apakah Anda yakin ingin menghapus data ini?</p>
        <div style="display:flex;gap:10px;justify-content:center;">
            <button class="btn btn-secondary" onclick="closeModal('modalConfirm')">Batal</button>
            <button class="btn btn-danger" id="btnConfirmDelete">Ya, Hapus</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script>
/* =========================================================
   GLOBAL STATE
========================================================= */
let currentMenu = 'penulis';
let editingId   = null;

/* =========================================================
   UTILITIES
========================================================= */
function showToast(msg, type = 'success') {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'toast show ' + type;
    setTimeout(() => t.classList.remove('show'), 2800);
}

function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
        .replace(/'/g,'&#039;');
}

/* =========================================================
   NAVIGATION
========================================================= */
document.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', () => {
        document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
        item.classList.add('active');
        currentMenu = item.dataset.menu;
        loadContent();
    });
});

function loadContent() {
    if (currentMenu === 'penulis')  loadPenulis();
    if (currentMenu === 'artikel')  loadArtikel();
    if (currentMenu === 'kategori') loadKategori();
}

/* =========================================================
   PENULIS
========================================================= */
async function loadPenulis() {
    document.getElementById('content').innerHTML = `
        <div class="toolbar">
            <h2>Kelola Penulis</h2>
            <button class="btn btn-primary" onclick="formPenulis()">+ Tambah Penulis</button>
        </div>
        <div id="tablePenulis">Memuat data...</div>`;

    try {
        const res  = await fetch('ambil_penulis.php');
        const data = await res.json();
        renderTablePenulis(data);
    } catch (e) {
        showToast('Gagal memuat data penulis', 'error');
    }
}

function renderTablePenulis(data) {
    if (!data.length) {
        document.getElementById('tablePenulis').innerHTML =
            '<div class="empty">Belum ada data penulis</div>';
        return;
    }
    let html = `<table>
        <thead><tr>
            <th>Foto</th><th>Nama</th><th>Username</th><th>Password</th><th>Aksi</th>
        </tr></thead><tbody>`;
    data.forEach(p => {
        html += `<tr>
            <td><img class="thumb" src="uploads_penulis/${escapeHtml(p.foto)}" onerror="this.src='uploads_penulis/default.png'"></td>
            <td>${escapeHtml(p.nama_depan)} ${escapeHtml(p.nama_belakang)}</td>
            <td>${escapeHtml(p.user_name)}</td>
            <td><span title="${escapeHtml(p.password)}">${escapeHtml(p.password.substring(0,20))}...</span></td>
            <td>
                <button class="btn btn-warning" onclick="formPenulis(${p.id})">Edit</button>
                <button class="btn btn-danger"  onclick="hapusPenulis(${p.id})">Hapus</button>
            </td>
        </tr>`;
    });
    html += '</tbody></table>';
    document.getElementById('tablePenulis').innerHTML = html;
}

async function formPenulis(id = null) {
    editingId = id;
    document.getElementById('modalTitle').textContent = id ? 'Edit Penulis' : 'Tambah Penulis';
    document.getElementById('modalBody').innerHTML = `
        <form id="formPenulis" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Depan</label>
                <input type="text" name="nama_depan" required>
            </div>
            <div class="form-group">
                <label>Nama Belakang</label>
                <input type="text" name="nama_belakang" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="user_name" required>
            </div>
            <div class="form-group">
                <label>Password ${id ? '(kosongkan jika tidak diubah)' : ''}</label>
                <input type="password" name="password" ${id ? '' : 'required'}>
            </div>
            <div class="form-group">
                <label>Foto (JPG/PNG, max 2MB)</label>
                <input type="file" name="foto" accept="image/*" onchange="previewImage(this,'prevFoto')">
                <img id="prevFoto" class="preview-img" style="display:none;">
            </div>
        </form>`;

    if (id) {
        const res = await fetch('ambil_satu_penulis.php?id=' + id);
        const d   = await res.json();
        const f   = document.forms.formPenulis;
        f.nama_depan.value    = d.nama_depan;
        f.nama_belakang.value = d.nama_belakang;
        f.user_name.value     = d.user_name;
        const prev = document.getElementById('prevFoto');
        prev.src = 'uploads_penulis/' + d.foto;
        prev.style.display = 'block';
    }

    document.getElementById('btnSave').onclick = simpanPenulis;
    openModal('modalForm');
}

async function simpanPenulis() {
    const form = document.getElementById('formPenulis');
    const fd   = new FormData(form);
    if (editingId) fd.append('id', editingId);
    const url = editingId ? 'update_penulis.php' : 'simpan_penulis.php';
    try {
        const res = await fetch(url, { method: 'POST', body: fd });
        const r   = await res.json();
        if (r.status === 'success') {
            showToast(r.message);
            closeModal('modalForm');
            loadPenulis();
        } else {
            showToast(r.message, 'error');
        }
    } catch (e) {
        showToast('Terjadi kesalahan: ' + e.message, 'error');
    }
}

function hapusPenulis(id) {
    document.getElementById('confirmMessage').textContent =
        'Apakah Anda yakin ingin menghapus penulis ini?';
    document.getElementById('btnConfirmDelete').onclick = async () => {
        const fd = new FormData();
        fd.append('id', id);
        try {
            const res = await fetch('hapus_penulis.php', { method: 'POST', body: fd });
            const r   = await res.json();
            showToast(r.message, r.status === 'success' ? 'success' : 'error');
            closeModal('modalConfirm');
            if (r.status === 'success') loadPenulis();
        } catch (e) {
            showToast('Terjadi kesalahan', 'error');
        }
    };
    openModal('modalConfirm');
}

/* =========================================================
   ARTIKEL
========================================================= */
async function loadArtikel() {
    document.getElementById('content').innerHTML = `
        <div class="toolbar">
            <h2>Kelola Artikel</h2>
            <button class="btn btn-primary" onclick="formArtikel()">+ Tambah Artikel</button>
        </div>
        <div id="tableArtikel">Memuat data...</div>`;

    try {
        const res  = await fetch('ambil_artikel.php');
        const data = await res.json();
        renderTableArtikel(data);
    } catch (e) {
        showToast('Gagal memuat data artikel', 'error');
    }
}

function renderTableArtikel(data) {
    if (!data.length) {
        document.getElementById('tableArtikel').innerHTML =
            '<div class="empty">Belum ada data artikel</div>';
        return;
    }
    let html = `<table>
        <thead><tr>
            <th>Gambar</th><th>Judul</th><th>Kategori</th>
            <th>Penulis</th><th>Tanggal</th><th>Aksi</th>
        </tr></thead><tbody>`;
    data.forEach(a => {
        html += `<tr>
            <td><img class="thumb-art" src="uploads_artikel/${escapeHtml(a.gambar)}"></td>
            <td>${escapeHtml(a.judul)}</td>
            <td>${escapeHtml(a.nama_kategori)}</td>
            <td>${escapeHtml(a.nama_depan)} ${escapeHtml(a.nama_belakang)}</td>
            <td>${escapeHtml(a.hari_tanggal)}</td>
            <td>
                <button class="btn btn-warning" onclick="formArtikel(${a.id})">Edit</button>
                <button class="btn btn-danger"  onclick="hapusArtikel(${a.id})">Hapus</button>
            </td>
        </tr>`;
    });
    html += '</tbody></table>';
    document.getElementById('tableArtikel').innerHTML = html;
}

async function formArtikel(id = null) {
    editingId = id;
    document.getElementById('modalTitle').textContent = id ? 'Edit Artikel' : 'Tambah Artikel';

    // ambil data dropdown penulis & kategori
    const [penulis, kategori] = await Promise.all([
        fetch('ambil_penulis.php').then(r => r.json()),
        fetch('ambil_kategori.php').then(r => r.json())
    ]);

    let optPenulis  = '<option value="">-- Pilih Penulis --</option>';
    penulis.forEach(p => optPenulis +=
        `<option value="${p.id}">${escapeHtml(p.nama_depan)} ${escapeHtml(p.nama_belakang)}</option>`);

    let optKategori = '<option value="">-- Pilih Kategori --</option>';
    kategori.forEach(k => optKategori +=
        `<option value="${k.id}">${escapeHtml(k.nama_kategori)}</option>`);

    document.getElementById('modalBody').innerHTML = `
        <form id="formArtikel" enctype="multipart/form-data">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="id_kategori" required>${optKategori}</select>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <select name="id_penulis" required>${optPenulis}</select>
            </div>
            <div class="form-group">
                <label>Isi Artikel</label>
                <textarea name="isi" rows="5" required></textarea>
            </div>
            <div class="form-group">
                <label>Gambar (JPG/PNG, max 2MB) ${id ? '(kosongkan jika tidak diubah)' : ''}</label>
                <input type="file" name="gambar" accept="image/*"
                       ${id ? '' : 'required'} onchange="previewImage(this,'prevArt')">
                <img id="prevArt" class="preview-img" style="display:none;">
            </div>
        </form>`;

    if (id) {
        const res = await fetch('ambil_satu_artikel.php?id=' + id);
        const d   = await res.json();
        const f   = document.forms.formArtikel;
        f.judul.value       = d.judul;
        f.id_kategori.value = d.id_kategori;
        f.id_penulis.value  = d.id_penulis;
        f.isi.value         = d.isi;
        const prev = document.getElementById('prevArt');
        prev.src = 'uploads_artikel/' + d.gambar;
        prev.style.display = 'block';
    }

    document.getElementById('btnSave').onclick = simpanArtikel;
    openModal('modalForm');
}

async function simpanArtikel() {
    const form = document.getElementById('formArtikel');
    const fd   = new FormData(form);
    if (editingId) fd.append('id', editingId);
    const url = editingId ? 'update_artikel.php' : 'simpan_artikel.php';
    try {
        const res = await fetch(url, { method: 'POST', body: fd });
        const r   = await res.json();
        if (r.status === 'success') {
            showToast(r.message);
            closeModal('modalForm');
            loadArtikel();
        } else {
            showToast(r.message, 'error');
        }
    } catch (e) {
        showToast('Terjadi kesalahan: ' + e.message, 'error');
    }
}

function hapusArtikel(id) {
    document.getElementById('confirmMessage').textContent =
        'Apakah Anda yakin ingin menghapus artikel ini? Gambar juga akan dihapus.';
    document.getElementById('btnConfirmDelete').onclick = async () => {
        const fd = new FormData();
        fd.append('id', id);
        try {
            const res = await fetch('hapus_artikel.php', { method: 'POST', body: fd });
            const r   = await res.json();
            showToast(r.message, r.status === 'success' ? 'success' : 'error');
            closeModal('modalConfirm');
            if (r.status === 'success') loadArtikel();
        } catch (e) {
            showToast('Terjadi kesalahan', 'error');
        }
    };
    openModal('modalConfirm');
}

/* =========================================================
   KATEGORI
========================================================= */
async function loadKategori() {
    document.getElementById('content').innerHTML = `
        <div class="toolbar">
            <h2>Kelola Kategori Artikel</h2>
            <button class="btn btn-primary" onclick="formKategori()">+ Tambah Kategori</button>
        </div>
        <div id="tableKategori">Memuat data...</div>`;

    try {
        const res  = await fetch('ambil_kategori.php');
        const data = await res.json();
        renderTableKategori(data);
    } catch (e) {
        showToast('Gagal memuat data kategori', 'error');
    }
}

function renderTableKategori(data) {
    if (!data.length) {
        document.getElementById('tableKategori').innerHTML =
            '<div class="empty">Belum ada data kategori</div>';
        return;
    }
    let html = `<table>
        <thead><tr>
            <th>Nama Kategori</th><th>Keterangan</th><th>Aksi</th>
        </tr></thead><tbody>`;
    data.forEach(k => {
        html += `<tr>
            <td>${escapeHtml(k.nama_kategori)}</td>
            <td>${escapeHtml(k.keterangan || '-')}</td>
            <td>
                <button class="btn btn-warning" onclick="formKategori(${k.id})">Edit</button>
                <button class="btn btn-danger"  onclick="hapusKategori(${k.id})">Hapus</button>
            </td>
        </tr>`;
    });
    html += '</tbody></table>';
    document.getElementById('tableKategori').innerHTML = html;
}

async function formKategori(id = null) {
    editingId = id;
    document.getElementById('modalTitle').textContent = id ? 'Edit Kategori' : 'Tambah Kategori';
    document.getElementById('modalBody').innerHTML = `
        <form id="formKategori">
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" rows="4"></textarea>
            </div>
        </form>`;
    if (id) {
        const res = await fetch('ambil_satu_kategori.php?id=' + id);
        const d   = await res.json();
        const f   = document.forms.formKategori;
        f.nama_kategori.value = d.nama_kategori;
        f.keterangan.value    = d.keterangan || '';
    }
    document.getElementById('btnSave').onclick = simpanKategori;
    openModal('modalForm');
}

async function simpanKategori() {
    const form = document.getElementById('formKategori');
    const fd   = new FormData(form);
    if (editingId) fd.append('id', editingId);
    const url = editingId ? 'update_kategori.php' : 'simpan_kategori.php';
    try {
        const res = await fetch(url, { method: 'POST', body: fd });
        const r   = await res.json();
        if (r.status === 'success') {
            showToast(r.message);
            closeModal('modalForm');
            loadKategori();
        } else {
            showToast(r.message, 'error');
        }
    } catch (e) {
        showToast('Terjadi kesalahan: ' + e.message, 'error');
    }
}

function hapusKategori(id) {
    document.getElementById('confirmMessage').textContent =
        'Apakah Anda yakin ingin menghapus kategori ini?';
    document.getElementById('btnConfirmDelete').onclick = async () => {
        const fd = new FormData();
        fd.append('id', id);
        try {
            const res = await fetch('hapus_kategori.php', { method: 'POST', body: fd });
            const r   = await res.json();
            showToast(r.message, r.status === 'success' ? 'success' : 'error');
            closeModal('modalConfirm');
            if (r.status === 'success') loadKategori();
        } catch (e) {
            showToast('Terjadi kesalahan', 'error');
        }
    };
    openModal('modalConfirm');
}

/* =========================================================
   IMAGE PREVIEW
========================================================= */
function previewImage(input, targetId) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById(targetId);
        img.src = e.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

/* INIT */
loadPenulis();
</script>
</body>
</html>
