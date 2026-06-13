<?php
// ============================================================
//  api.php  —  Satu file API untuk SEMUA endpoint
//  Akses: api.php?r=<route>
//  Route publik  : menus | galeri | ulasan | ulasan_post
//  Route admin   : admin_stats | admin_menu_* | admin_gallery_*
//                  admin_outlet_* | admin_ulasan_* | admin_login | admin_logout
// ============================================================
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$r  = $_GET['r'] ?? '';
$db = getDB();
$m  = $_SERVER['REQUEST_METHOD'];

// ─────────────────────────────────────────────────────────────
//  PUBLIK — MENU
// ─────────────────────────────────────────────────────────────
if ($r === 'menus') {
    $cat = $_GET['kategori'] ?? 'all';
    if ($cat !== 'all') {
        $s = $db->prepare("SELECT * FROM menus WHERE status_ketersediaan='tersedia' AND kategori=? ORDER BY id_menu");
        $s->execute([$cat]);
    } else {
        $s = $db->query("SELECT * FROM menus WHERE status_ketersediaan='tersedia' ORDER BY id_menu");
    }
    jsonRes(true, '', $s->fetchAll());
}

// ─────────────────────────────────────────────────────────────
//  PUBLIK — GALERI & OUTLET
// ─────────────────────────────────────────────────────────────
if ($r === 'galeri') {
    $galleries = $db->query("SELECT * FROM galleries ORDER BY id_gallery DESC")->fetchAll();
    $outlets   = $db->query("SELECT * FROM outlets ORDER BY id_outlet")->fetchAll();
    jsonRes(true, '', ['galleries'=>$galleries,'outlets'=>$outlets]);
}

// ─────────────────────────────────────────────────────────────
//  PUBLIK — ULASAN GET
// ─────────────────────────────────────────────────────────────
if ($r === 'ulasan') {
    $rows = $db->query("
        SELECT u.*, m.nama_sate
        FROM ulasan u JOIN menus m ON u.id_menu=m.id_menu
        ORDER BY u.tanggal_ulasan DESC LIMIT 100
    ")->fetchAll();
    $avg   = count($rows) ? round(array_sum(array_column($rows,'rating'))/count($rows),1) : 0;
    $menus = $db->query("SELECT id_menu, nama_sate FROM menus WHERE status_ketersediaan='tersedia' ORDER BY nama_sate")->fetchAll();
    jsonRes(true,'',['ulasan'=>$rows,'avg'=>$avg,'total'=>count($rows),'menus'=>$menus]);
}

// ─────────────────────────────────────────────────────────────
//  PUBLIK — ULASAN POST (kirim ulasan baru)
// ─────────────────────────────────────────────────────────────
if ($r === 'ulasan_post' && $m === 'POST') {
    $b   = json_decode(file_get_contents('php://input'),true) ?? $_POST;
    $mid = (int)($b['id_menu']        ?? 0);
    $nam = trim($b['nama_pelanggan']  ?? '');
    $rat = (int)($b['rating']         ?? 0);
    $txt = trim($b['ulasan_teks']     ?? '');
    if (!$mid||!$nam||$rat<1||$rat>5) jsonRes(false,'Data tidak lengkap atau tidak valid.');
    $chk = $db->prepare("SELECT id_menu FROM menus WHERE id_menu=?");
    $chk->execute([$mid]);
    if (!$chk->fetch()) jsonRes(false,'Menu tidak ditemukan.');
    $db->prepare("INSERT INTO ulasan(id_menu,nama_pelanggan,rating,ulasan_teks,tanggal_ulasan) VALUES(?,?,?,?,CURDATE())")
       ->execute([$mid,$nam,$rat,$txt]);
    jsonRes(true,'Ulasan berhasil dikirim! Terima kasih 🙏');
}

// ─────────────────────────────────────────────────────────────
//  ADMIN — LOGIN
// ─────────────────────────────────────────────────────────────
if ($r === 'admin_login' && $m === 'POST') {
    $b    = json_decode(file_get_contents('php://input'),true) ?? $_POST;
    $user = trim($b['username'] ?? '');
    $pass = $b['password'] ?? '';
    if (!$user||!$pass) jsonRes(false,'Username dan password wajib diisi.');
    $s = $db->prepare("SELECT * FROM admin_web WHERE username=?");
    $s->execute([$user]);
    $admin = $s->fetch();
    if ($admin && password_verify($pass,$admin['password'])) {
        $_SESSION['admin_id']   = $admin['id_user'];
        $_SESSION['admin_nama'] = $admin['nama_lengkap'];
        $_SESSION['admin_user'] = $admin['username'];
        jsonRes(true,'Login berhasil.',['nama'=>$admin['nama_lengkap']]);
    }
    jsonRes(false,'Username atau password salah.');
}

// ─────────────────────────────────────────────────────────────
//  ADMIN — LOGOUT
// ─────────────────────────────────────────────────────────────
if ($r === 'admin_logout') {
    session_destroy();
    jsonRes(true,'Logout berhasil.');
}

// ─────────────────────────────────────────────────────────────
//  SEMUA ROUTE ADMIN DI BAWAH INI WAJIB LOGIN
// ─────────────────────────────────────────────────────────────
if (str_starts_with($r,'admin_') && $r !== 'admin_login') {
    if (empty($_SESSION['admin_id'])) jsonRes(false,'Unauthorized. Silakan login terlebih dahulu.');
}

$uid = (int)($_SESSION['admin_id'] ?? 0);

// ─── ADMIN: CEK SESI ─────────────────────────────────────────
if ($r === 'admin_check') {
    if (empty($_SESSION['admin_id'])) jsonRes(false,'not_logged_in');
    jsonRes(true,'logged_in',['nama'=>$_SESSION['admin_nama'],'user'=>$_SESSION['admin_user']]);
}

// ─── ADMIN: STATISTIK DASHBOARD ──────────────────────────────
if ($r === 'admin_stats') {
    jsonRes(true,'',[ 
        'total_menu'    => $db->query("SELECT COUNT(*) FROM menus")->fetchColumn(),
        'tersedia'      => $db->query("SELECT COUNT(*) FROM menus WHERE status_ketersediaan='tersedia'")->fetchColumn(),
        'total_gallery' => $db->query("SELECT COUNT(*) FROM galleries")->fetchColumn(),
        'total_outlet'  => $db->query("SELECT COUNT(*) FROM outlets")->fetchColumn(),
        'total_ulasan'  => $db->query("SELECT COUNT(*) FROM ulasan")->fetchColumn(),
        'avg_rating'    => $db->query("SELECT ROUND(AVG(rating),1) FROM ulasan")->fetchColumn() ?: '—',
    ]);
}

// ─── ADMIN: MENU GET ─────────────────────────────────────────
if ($r === 'admin_menu_get') {
    $rows = $db->query("SELECT m.*,a.nama_lengkap AS oleh FROM menus m JOIN admin_web a ON m.id_user=a.id_user ORDER BY m.id_menu")->fetchAll();
    jsonRes(true,'',$rows);
}

// ─── ADMIN: MENU TAMBAH ──────────────────────────────────────
if ($r === 'admin_menu_add' && $m === 'POST') {
    $nama   = trim($_POST['nama_sate']  ?? '');
    $kat    = trim($_POST['kategori']   ?? 'sate');
    $desc   = trim($_POST['deskripsi']  ?? '');
    $harga  = (float)($_POST['harga']  ?? 0);
    $status = trim($_POST['status']     ?? 'tersedia');
    $badge  = trim($_POST['badge']      ?? '');
    if (!$nama||$harga<=0) jsonRes(false,'Nama dan harga wajib diisi.');
    $gambar = null;
    if (!empty($_FILES['gambar']['tmp_name'])) {
        $gambar = uploadGambar($_FILES['gambar'],'menu',2);
        if (!$gambar) jsonRes(false,'Gagal upload gambar (max 2MB, format jpg/png/webp).');
    }
    $db->prepare("INSERT INTO menus(id_user,nama_sate,kategori,deskripsi_menu,gambar_menu,harga,status_ketersediaan,badge) VALUES(?,?,?,?,?,?,?,?)")
       ->execute([$uid,$nama,$kat,$desc,$gambar,$harga,$status,$badge]);
    jsonRes(true,'Menu berhasil ditambahkan.');
}

// ─── ADMIN: MENU EDIT ────────────────────────────────────────
if ($r === 'admin_menu_edit' && $m === 'POST') {
    $id     = (int)($_POST['id_menu']   ?? 0);
    $nama   = trim($_POST['nama_sate']  ?? '');
    $kat    = trim($_POST['kategori']   ?? 'sate');
    $desc   = trim($_POST['deskripsi']  ?? '');
    $harga  = (float)($_POST['harga']  ?? 0);
    $status = trim($_POST['status']     ?? 'tersedia');
    $badge  = trim($_POST['badge']      ?? '');
    if (!$id||!$nama||$harga<=0) jsonRes(false,'Data tidak lengkap.');
    $old    = $db->prepare("SELECT gambar_menu FROM menus WHERE id_menu=?");
    $old->execute([$id]);
    $gambar = $old->fetchColumn();
    if (!empty($_FILES['gambar']['tmp_name'])) {
        $newImg = uploadGambar($_FILES['gambar'],'menu',2);
        if (!$newImg) jsonRes(false,'Gagal upload gambar.');
        $gambar = $newImg;
    }
    $db->prepare("UPDATE menus SET nama_sate=?,kategori=?,deskripsi_menu=?,gambar_menu=?,harga=?,status_ketersediaan=?,badge=? WHERE id_menu=?")
       ->execute([$nama,$kat,$desc,$gambar,$harga,$status,$badge,$id]);
    jsonRes(true,'Menu berhasil diperbarui.');
}

// ─── ADMIN: MENU HAPUS ───────────────────────────────────────
if ($r === 'admin_menu_del' && $m === 'POST') {
    $id = (int)(json_decode(file_get_contents('php://input'),true)['id'] ?? $_POST['id'] ?? 0);
    if (!$id) jsonRes(false,'ID tidak valid.');
    $db->prepare("DELETE FROM menus WHERE id_menu=?")->execute([$id]);
    jsonRes(true,'Menu berhasil dihapus.');
}

// ─── ADMIN: GALERI GET ───────────────────────────────────────
if ($r === 'admin_gallery_get') {
    $rows = $db->query("SELECT g.*,a.nama_lengkap AS oleh FROM galleries g JOIN admin_web a ON g.id_user=a.id_user ORDER BY g.id_gallery DESC")->fetchAll();
    jsonRes(true,'',$rows);
}

// ─── ADMIN: GALERI TAMBAH ────────────────────────────────────
if ($r === 'admin_gallery_add' && $m === 'POST') {
    $ket = trim($_POST['keterangan'] ?? '');
    if (empty($_FILES['gambar']['tmp_name'])) jsonRes(false,'File gambar wajib diunggah.');
    $file = uploadGambar($_FILES['gambar'],'gallery',3);
    if (!$file) jsonRes(false,'Gagal upload gambar (max 3MB, format jpg/png/webp).');
    $db->prepare("INSERT INTO galleries(id_user,file_gambar,keterangan) VALUES(?,?,?)")->execute([$uid,$file,$ket]);
    jsonRes(true,'Foto galeri berhasil ditambahkan.');
}

// ─── ADMIN: GALERI HAPUS ─────────────────────────────────────
if ($r === 'admin_gallery_del' && $m === 'POST') {
    $id = (int)(json_decode(file_get_contents('php://input'),true)['id'] ?? $_POST['id'] ?? 0);
    $db->prepare("DELETE FROM galleries WHERE id_gallery=?")->execute([$id]);
    jsonRes(true,'Foto galeri berhasil dihapus.');
}

// ─── ADMIN: OUTLET GET ───────────────────────────────────────
if ($r === 'admin_outlet_get') {
    jsonRes(true,'',$db->query("SELECT * FROM outlets ORDER BY id_outlet")->fetchAll());
}

// ─── ADMIN: OUTLET TAMBAH ────────────────────────────────────
if ($r === 'admin_outlet_add' && $m === 'POST') {
    $b = json_decode(file_get_contents('php://input'),true) ?? $_POST;
    $nama  = trim($b['nama_cabang']     ?? '');
    $alam  = trim($b['alamat_lengkap']  ?? '');
    $jam   = trim($b['jam_operasional'] ?? '');
    $telp  = trim($b['nomor_telepon']   ?? '');
    if (!$nama||!$alam) jsonRes(false,'Nama dan alamat wajib diisi.');
    $db->prepare("INSERT INTO outlets(id_user,nama_cabang,alamat_lengkap,jam_operasional,nomor_telepon) VALUES(?,?,?,?,?)")
       ->execute([$uid,$nama,$alam,$jam,$telp]);
    jsonRes(true,'Outlet berhasil ditambahkan.');
}

// ─── ADMIN: OUTLET EDIT ──────────────────────────────────────
if ($r === 'admin_outlet_edit' && $m === 'POST') {
    $b = json_decode(file_get_contents('php://input'),true) ?? $_POST;
    $id    = (int)($b['id_outlet']       ?? 0);
    $nama  = trim($b['nama_cabang']      ?? '');
    $alam  = trim($b['alamat_lengkap']   ?? '');
    $jam   = trim($b['jam_operasional']  ?? '');
    $telp  = trim($b['nomor_telepon']    ?? '');
    if (!$id||!$nama||!$alam) jsonRes(false,'Data tidak lengkap.');
    $db->prepare("UPDATE outlets SET nama_cabang=?,alamat_lengkap=?,jam_operasional=?,nomor_telepon=? WHERE id_outlet=?")
       ->execute([$nama,$alam,$jam,$telp,$id]);
    jsonRes(true,'Outlet berhasil diperbarui.');
}

// ─── ADMIN: OUTLET HAPUS ─────────────────────────────────────
if ($r === 'admin_outlet_del' && $m === 'POST') {
    $id = (int)(json_decode(file_get_contents('php://input'),true)['id'] ?? 0);
    $db->prepare("DELETE FROM outlets WHERE id_outlet=?")->execute([$id]);
    jsonRes(true,'Outlet berhasil dihapus.');
}

// ─── ADMIN: ULASAN GET ───────────────────────────────────────
if ($r === 'admin_ulasan_get') {
    $rows = $db->query("SELECT u.*,m.nama_sate FROM ulasan u JOIN menus m ON u.id_menu=m.id_menu ORDER BY u.tanggal_ulasan DESC")->fetchAll();
    jsonRes(true,'',$rows);
}

// ─── ADMIN: ULASAN HAPUS ─────────────────────────────────────
if ($r === 'admin_ulasan_del' && $m === 'POST') {
    $id = (int)(json_decode(file_get_contents('php://input'),true)['id'] ?? 0);
    $db->prepare("DELETE FROM ulasan WHERE id_ulasan=?")->execute([$id]);
    jsonRes(true,'Ulasan berhasil dihapus.');
}

jsonRes(false,'Route tidak dikenali: '.$r);
