<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel — Sate Sabar Menanti</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
/* ══════════════════════════════════════════════════════════════
   RESET & VARIABEL
══════════════════════════════════════════════════════════════ */
*{box-sizing:border-box;margin:0;padding:0}
:root{
  --br:#5C2D0A; --brl:#8B4513; --cr:#FDF8F0; --crd:#F5EDD8; --crp:#EDD9B0;
  --em:#D4521C; --go:#C8961A; --tx:#2C1810; --mu:#7A5C4A;
  --ok:#27ae60; --er:#c0392b; --bl:#2980b9; --sb:220px;
}
body{font-family:'DM Sans',sans-serif;background:#f0ebe3;color:var(--tx)}

/* ══════════════════════════════════════════════════════════════
   LAYAR LOGIN
══════════════════════════════════════════════════════════════ */
#screen-login{display:flex;min-height:100vh;align-items:center;justify-content:center;
  background:linear-gradient(135deg,var(--br),var(--brl));padding:1rem}
.login-card{background:#fff;border-radius:16px;padding:2.5rem;width:100%;max-width:400px;box-shadow:0 20px 60px rgba(0,0,0,.3)}
.login-logo{text-align:center;margin-bottom:2rem}
.login-logo .ico{font-size:3rem;display:block;margin-bottom:.5rem}
.login-logo .ttl{font-family:'Playfair Display',serif;font-size:1.4rem;color:var(--br);font-weight:900}
.login-logo .sub{font-size:11px;color:var(--mu);letter-spacing:2px;text-transform:uppercase;margin-top:.2rem}
.login-logo .bdg{display:inline-block;background:var(--em);color:#fff;font-size:10px;padding:3px 10px;border-radius:20px;letter-spacing:1px;text-transform:uppercase;margin-top:.5rem}
.lbl{display:block;font-size:11px;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.35rem;font-weight:500}
.inp{width:100%;border:1.5px solid #e5d9cc;border-radius:8px;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:14px;color:var(--tx);background:var(--cr);outline:none;transition:border .2s}
.inp:focus{border-color:var(--br)}
.fg{margin-bottom:1rem}
.btn-login{width:100%;background:var(--br);color:#fff;border:none;padding:11px;border-radius:8px;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:500;cursor:pointer;letter-spacing:.5px;transition:background .2s;margin-top:.5rem}
.btn-login:hover{background:var(--brl)}
.err-box{background:#fff3f3;border:1px solid #f5c6c6;color:#9b2c2c;padding:.75rem 1rem;border-radius:8px;font-size:13px;margin-bottom:1rem;text-align:center;display:none}
.back-lnk{text-align:center;margin-top:1.5rem;font-size:12px;color:var(--mu)}
.back-lnk a{color:var(--em);text-decoration:none;font-weight:500}

/* ══════════════════════════════════════════════════════════════
   LAYAR DASHBOARD
══════════════════════════════════════════════════════════════ */
#screen-dash{display:none;min-height:100vh}
.sidebar{width:var(--sb);background:var(--br);color:#fff;display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:200;overflow-y:auto}
.sb-brand{padding:1.2rem;border-bottom:1px solid rgba(255,255,255,.12);display:flex;align-items:center;gap:.7rem}
.sb-brand .ico{font-size:1.6rem}
.sb-brand .nm{font-family:'Playfair Display',serif;font-size:1rem;line-height:1.2}
.sb-brand .sub{font-size:10px;opacity:.6;letter-spacing:1px;text-transform:uppercase}
.sb-nav{flex:1;padding:.75rem 0}
.sb-item{display:flex;align-items:center;gap:.75rem;padding:.65rem 1.2rem;color:rgba(255,255,255,.75);cursor:pointer;font-size:13.5px;transition:.15s;border-left:3px solid transparent}
.sb-item:hover,.sb-item.active{background:rgba(255,255,255,.1);color:#fff;border-left-color:var(--go)}
.sb-item .ico{font-size:1.05rem;width:22px;text-align:center;flex-shrink:0}
.sb-foot{padding:1rem 1.2rem;border-top:1px solid rgba(255,255,255,.12);font-size:12px;opacity:.7}
.sb-logout{display:flex;align-items:center;gap:.5rem;color:rgba(255,255,255,.7);text-decoration:none;font-size:13px;padding:.5rem .75rem;border-radius:6px;transition:.15s;margin-top:.5rem;cursor:pointer;background:none;border:none;width:100%;font-family:'DM Sans',sans-serif}
.sb-logout:hover{background:rgba(220,80,80,.25);color:#ff9a9a}

.main-area{margin-left:var(--sb);display:flex;flex-direction:column;min-height:100vh}
.topbar{background:#fff;padding:.85rem 1.75rem;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--crd);position:sticky;top:0;z-index:100}
.topbar-ttl{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--br)}
.topbar-r{display:flex;align-items:center;gap:.75rem;font-size:13px;color:var(--mu)}
.adm-badge{background:var(--br);color:#fff;padding:4px 12px;border-radius:20px;font-size:11px}
.content{padding:1.5rem 1.75rem;flex:1}
.panel{display:none}.panel.active{display:block}

/* STAT CARDS */
.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:1rem;margin-bottom:1.75rem}
.sc{background:#fff;border-radius:10px;padding:1.2rem;border-top:4px solid var(--em);box-shadow:0 1px 4px rgba(0,0,0,.06)}
.sc.g{border-top-color:var(--ok)}.sc.b{border-top-color:var(--bl)}.sc.gold{border-top-color:var(--go)}
.sc-num{font-family:'Playfair Display',serif;font-size:2rem;font-weight:900;color:var(--br)}
.sc-lbl{font-size:11px;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;margin-top:.2rem}

/* CARD / TABLE */
.card{background:#fff;border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,.07);overflow:hidden;margin-bottom:1.5rem}
.card-hd{display:flex;align-items:center;justify-content:space-between;padding:1rem 1.25rem;border-bottom:1px solid var(--crd)}
.card-hd h3{font-family:'Playfair Display',serif;font-size:1rem;color:var(--br)}
.card-bd{padding:1.25rem}
.tw{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:13px}
th{background:var(--crd);color:var(--mu);font-weight:500;text-align:left;padding:8px 12px;font-size:11px;text-transform:uppercase;letter-spacing:.5px}
td{padding:9px 12px;border-bottom:1px solid #f0ebe3;vertical-align:middle}
tr:hover td{background:#fdf9f4}
.tag{display:inline-block;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:500}
.ok-tag{background:#d4edda;color:#155724}.er-tag{background:#f8d7da;color:#721c24}.br-tag{background:var(--crd);color:var(--br)}
.td-img{width:50px;height:44px;object-fit:cover;border-radius:6px;border:1px solid var(--crd)}
.td-ph{width:50px;height:44px;background:var(--crd);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.4rem}
.acts{display:flex;gap:.4rem}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:.35rem;padding:7px 14px;border:none;border-radius:6px;font-family:'DM Sans',sans-serif;font-size:13px;font-weight:500;cursor:pointer;transition:.15s}
.btn-p{background:var(--br);color:#fff}.btn-p:hover{background:var(--brl)}
.btn-d{background:var(--er);color:#fff}.btn-d:hover{opacity:.85}
.btn-w{background:var(--go);color:var(--tx)}.btn-w:hover{opacity:.85}
.btn-sm{padding:4px 10px;font-size:12px}

/* MODAL */
.overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:300;align-items:center;justify-content:center;padding:1rem}
.overlay.open{display:flex}
.modal{background:#fff;border-radius:12px;width:100%;max-width:520px;max-height:92vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.25)}
.mod-hd{padding:1.1rem 1.4rem;border-bottom:1px solid var(--crd);display:flex;align-items:center;justify-content:space-between}
.mod-hd h3{font-family:'Playfair Display',serif;color:var(--br);font-size:1.1rem}
.mod-x{background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--mu);padding:.2rem .4rem;border-radius:4px}.mod-x:hover{background:var(--crd)}
.mod-bd{padding:1.4rem}
.mod-ft{padding:.9rem 1.4rem;border-top:1px solid var(--crd);display:flex;justify-content:flex-end;gap:.6rem}
.mfg{margin-bottom:1rem}
.mfg label{display:block;font-size:11px;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;margin-bottom:.3rem;font-weight:500}
.mfg input,.mfg select,.mfg textarea{width:100%;border:1.5px solid #e5d9cc;border-radius:8px;padding:9px 12px;font-family:'DM Sans',sans-serif;font-size:13.5px;color:var(--tx);background:var(--cr);outline:none;transition:border .2s}
.mfg input:focus,.mfg select:focus,.mfg textarea:focus{border-color:var(--br)}
.mfg textarea{resize:vertical;min-height:80px}
.fr{display:grid;grid-template-columns:1fr 1fr;gap:.75rem}

/* GALLERY GRID */
.gal-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:1rem}
.gal-item{position:relative;border-radius:8px;overflow:hidden;background:var(--crd);aspect-ratio:4/3}
.gal-item img{width:100%;height:100%;object-fit:cover}
.gal-item .gcap{position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.55);color:#fff;font-size:11px;padding:.3rem .5rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.gal-item .gdel{position:absolute;top:.35rem;right:.35rem;background:var(--er);color:#fff;border:none;border-radius:4px;padding:3px 7px;font-size:11px;cursor:pointer;opacity:0;transition:.15s}
.gal-item:hover .gdel{opacity:1}
.gal-emoji{display:flex;align-items:center;justify-content:center;font-size:3rem;height:100%}

/* TOAST */
#toast{position:fixed;bottom:1.5rem;right:1.5rem;background:#333;color:#fff;padding:.75rem 1.25rem;border-radius:8px;font-size:13px;z-index:9999;transform:translateY(80px);opacity:0;transition:.3s;max-width:300px;pointer-events:none}
#toast.show{transform:translateY(0);opacity:1}
#toast.ok{background:var(--ok)}#toast.er{background:var(--er)}

/* MISC */
.loading-state{text-align:center;padding:2.5rem;color:var(--mu);grid-column:1/-1}
.star-gold{color:#F5A623}
.info-box{background:var(--crd);border-left:4px solid var(--go);border-radius:8px;padding:1rem 1.25rem;font-size:13.5px;line-height:1.8;color:var(--mu);margin-bottom:1.5rem}
.info-box strong{color:var(--br)}

/* ── RESPONSIVE ADMIN ───────────────────────────────────────── */
@media (max-width: 900px) {
    :root { --sb: 0px; }
    .sidebar { width: 100%; height: auto; position: relative; flex-direction: row; flex-wrap: wrap; }
    .sb-brand { width: 100%; }
    .sb-nav { display: flex; flex-direction: row; flex-wrap: wrap; padding: .4rem; gap: .25rem; width: 100%; }
    .sb-item { border-left: none; border-bottom: 3px solid transparent; border-radius: 6px; padding: .5rem .75rem; font-size: 12px; }
    .sb-item.active { border-left: none; border-bottom-color: var(--go); }
    .sb-foot { display: none; }
    .main-area { margin-left: 0; }
    .content { padding: 1rem; }
    .stats { grid-template-columns: repeat(3, 1fr); }
    .fr { grid-template-columns: 1fr; }
    .gal-grid { grid-template-columns: repeat(3, 1fr); }
    .modal { max-width: 95vw; }
}

@media (max-width: 600px) {
    .stats { grid-template-columns: repeat(2, 1fr); }
    .topbar { padding: .75rem 1rem; }
    .topbar-ttl { font-size: .95rem; }
    table { font-size: 12px; }
    th, td { padding: 7px 8px; }
    .gal-grid { grid-template-columns: repeat(2, 1fr); }
    .acts { flex-direction: column; }
    .sb-item { font-size: 11px; padding: .4rem .5rem; }
    .sb-item .ico { display: none; }
}

@media (max-width: 400px) {
    .stats { grid-template-columns: repeat(2, 1fr); }
    .sc-num { font-size: 1.5rem; }
    .login-card { padding: 1.5rem; }
}

/* Fix tabel melebar di HP */
@media (max-width: 768px) {
    .tw { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    
    /* Sembunyikan kolom yang tidak terlalu penting di HP */
    .hide-mobile { display: none; }
    
    /* Sidebar jadi scroll horizontal */
    .sb-nav { overflow-x: auto; flex-wrap: nowrap; }
    .sb-item { white-space: nowrap; flex-shrink: 0; }
    
    /* Modal full screen di HP */
    .overlay { padding: 0; align-items: flex-end; }
    .modal { border-radius: 12px 12px 0 0; max-height: 85vh; max-width: 100%; }
    
    /* Topbar lebih compact */
    .topbar-r span.adm-badge { display: none; }
}
</style>
</head>
<body>

<!-- ════════════════════════════════════════════════════════
     LAYAR LOGIN
════════════════════════════════════════════════════════ -->
<div id="screen-login">
    <div class="login-card">
        <div class="login-logo">
            <span class="ico">🍢</span>
            <div class="ttl">Sate Sabar Menanti</div>
            <div class="sub">Panel Administrator</div>
            <span class="bdg">🔒 Admin Only</span>
        </div>

        <div class="err-box" id="login-err"></div>

        <div class="fg"><label class="lbl">Username</label><input class="inp" type="text" id="l-user" placeholder="Masukkan username" autofocus></div>
        <div class="fg"><label class="lbl">Password</label><input class="inp" type="password" id="l-pass" placeholder="Masukkan password"></div>
        <button class="btn-login" id="login-btn" onclick="doLogin()">Masuk →</button>

        <div class="back-lnk">← <a href="../index.php">Kembali ke Website</a></div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════
     LAYAR DASHBOARD
════════════════════════════════════════════════════════ -->
<div id="screen-dash">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sb-brand">
            <span class="ico">🍢</span>
            <div><div class="nm">Sate Sabar Menanti</div><div class="sub">Admin Panel</div></div>
        </div>
        <nav class="sb-nav">
            <div class="sb-item active" onclick="goPanel('dashboard',this)"><span class="ico">📊</span> Dashboard</div>
            <div class="sb-item" onclick="goPanel('menu',this)"><span class="ico">🍢</span> Kelola Menu</div>
            <div class="sb-item" onclick="goPanel('galeri',this)"><span class="ico">🖼️</span> Kelola Galeri</div>
            <div class="sb-item" onclick="goPanel('outlet',this)"><span class="ico">📍</span> Kelola Outlet</div>
            <div class="sb-item" onclick="goPanel('ulasan',this)"><span class="ico">⭐</span> Kelola Ulasan</div>
        </nav>
        <div class="sb-foot">
            Masuk sebagai:<br><strong id="nama-admin">—</strong>
            <button class="sb-logout" onclick="doLogout()">🚪 Logout</button>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main-area">
        <div class="topbar">
            <div class="topbar-ttl" id="page-ttl">Dashboard</div>
            <div class="topbar-r">
                <span class="adm-badge">🔒 Admin</span>
                <a href="../index.php" target="_blank" style="color:var(--em);font-size:12px;text-decoration:none">🌐 Lihat Website →</a>
            </div>
        </div>

        <div class="content">

            <!-- ── DASHBOARD ─────────────────────────────── -->
            <div class="panel active" id="panel-dashboard">
                <div class="stats" id="stat-cards">
                    <div class="sc"><div class="sc-num" id="s-menu">—</div><div class="sc-lbl">Total Menu</div></div>
                    <div class="sc g"><div class="sc-num" id="s-tsdia">—</div><div class="sc-lbl">Menu Tersedia</div></div>
                    <div class="sc b"><div class="sc-num" id="s-gal">—</div><div class="sc-lbl">Foto Galeri</div></div>
                    <div class="sc"><div class="sc-num" id="s-out">—</div><div class="sc-lbl">Outlet</div></div>
                    <div class="sc gold"><div class="sc-num" id="s-ul">—</div><div class="sc-lbl">Total Ulasan</div></div>
                    <div class="sc gold"><div class="sc-num" id="s-avg">—</div><div class="sc-lbl">Rata-rata Rating</div></div>
                </div>
                <div class="info-box">
                    <p>🍢 <strong>Kelola Menu</strong> — Tambah, ubah, atau hapus item menu beserta gambar, harga, dan kategori.</p>
                    <p>🖼️ <strong>Kelola Galeri</strong> — Unggah foto promosi atau suasana restoran.</p>
                    <p>📍 <strong>Kelola Outlet</strong> — Atur informasi cabang: nama, alamat, jam buka, dan telepon.</p>
                    <p>⭐ <strong>Kelola Ulasan</strong> — Pantau dan hapus ulasan pelanggan yang tidak sesuai.</p>
                    <p style="margin-top:.75rem;padding:.75rem;background:var(--cr);border-radius:6px;color:var(--br)">
                        💡 Semua perubahan langsung terlihat di website pelanggan secara real-time.
                    </p>
                </div>
            </div>

            <!-- ── MENU ──────────────────────────────────── -->
            <div class="panel" id="panel-menu">
                <div class="card">
                    <div class="card-hd"><h3>Daftar Menu</h3><button class="btn btn-p" onclick="openMenuMod()">+ Tambah Menu</button></div>
                    <div class="card-bd">
                        <div class="tw">
                            <table><thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Badge</th><th>Aksi</th></tr></thead>
                            <tbody id="menu-tb"><tr><td colspan="7" class="loading-state">⏳ Memuat…</td></tr></tbody></table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── GALERI ────────────────────────────────── -->
            <div class="panel" id="panel-galeri">
                <div class="card">
                    <div class="card-hd"><h3>Galeri Foto</h3><button class="btn btn-p" onclick="openGalMod()">+ Tambah Foto</button></div>
                    <div class="card-bd">
                        <div class="gal-grid" id="gal-grid"><div class="loading-state">⏳ Memuat…</div></div>
                    </div>
                </div>
            </div>

            <!-- ── OUTLET ────────────────────────────────── -->
            <div class="panel" id="panel-outlet">
                <div class="card">
                    <div class="card-hd"><h3>Daftar Outlet / Cabang</h3><button class="btn btn-p" onclick="openOutMod()">+ Tambah Outlet</button></div>
                    <div class="card-bd">
                        <div class="tw">
                            <table><thead><tr><th>Nama Cabang</th><th>Alamat</th><th>Jam Operasional</th><th>Telepon</th><th>Aksi</th></tr></thead>
                            <tbody id="out-tb"><tr><td colspan="5" class="loading-state">⏳ Memuat…</td></tr></tbody></table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── ULASAN ────────────────────────────────── -->
            <div class="panel" id="panel-ulasan">
                <div class="card">
                    <div class="card-hd"><h3>Ulasan Pelanggan</h3></div>
                    <div class="card-bd">
                        <div class="tw">
                            <table><thead><tr><th>Pelanggan</th><th>Menu</th><th>Rating</th><th>Komentar</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                            <tbody id="ul-tb"><tr><td colspan="6" class="loading-state">⏳ Memuat…</td></tr></tbody></table>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /content -->
    </div><!-- /main-area -->
</div><!-- /screen-dash -->

<!-- ════════════════════════════════════════════════════════
     MODAL: MENU
════════════════════════════════════════════════════════ -->
<div class="overlay" id="mod-menu">
    <div class="modal">
        <div class="mod-hd"><h3 id="menu-mod-ttl">Tambah Menu</h3><button class="mod-x" onclick="closeMod('mod-menu')">✕</button></div>
        <div class="mod-bd">
            <input type="hidden" id="m-id">
            <div class="fr">
                <div class="mfg"><label>Nama Menu *</label><input type="text" id="m-nama" placeholder="cth. Sate Ayam"></div>
                <div class="mfg"><label>Kategori *</label>
                    <select id="m-kat"><option value="sate">Sate</option><option value="lontong">Lontong & Nasi</option><option value="minuman">Minuman</option></select>
                </div>
            </div>
            <div class="mfg"><label>Deskripsi</label><textarea id="m-desc" placeholder="Deskripsi singkat menu…"></textarea></div>
            <div class="fr">
                <div class="mfg"><label>Harga (Rp) *</label><input type="number" id="m-harga" placeholder="25000" min="0"></div>
                <div class="mfg"><label>Badge</label><input type="text" id="m-badge" placeholder="cth. Terlaris, Pedas"></div>
            </div>
            <div class="fr">
                <div class="mfg"><label>Status</label>
                    <select id="m-status"><option value="tersedia">Tersedia</option><option value="tidak tersedia">Tidak Tersedia</option></select>
                </div>
                <div class="mfg"><label>Gambar (jpg/png/webp, max 2MB)</label><input type="file" id="m-gambar" accept="image/*"></div>
            </div>
        </div>
        <div class="mod-ft">
            <button class="btn" style="background:#eee;color:#333" onclick="closeMod('mod-menu')">Batal</button>
            <button class="btn btn-p" onclick="saveMenu()">💾 Simpan</button>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════
     MODAL: GALERI
════════════════════════════════════════════════════════ -->
<div class="overlay" id="mod-gal">
    <div class="modal">
        <div class="mod-hd"><h3>Tambah Foto Galeri</h3><button class="mod-x" onclick="closeMod('mod-gal')">✕</button></div>
        <div class="mod-bd">
            <div class="mfg"><label>File Foto (jpg/png/webp, max 3MB) *</label><input type="file" id="g-file" accept="image/*"></div>
            <div class="mfg"><label>Keterangan</label><textarea id="g-ket" placeholder="cth. Suasana warung, Proses memanggang…"></textarea></div>
        </div>
        <div class="mod-ft">
            <button class="btn" style="background:#eee;color:#333" onclick="closeMod('mod-gal')">Batal</button>
            <button class="btn btn-p" onclick="saveGal()">💾 Simpan</button>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════
     MODAL: OUTLET
════════════════════════════════════════════════════════ -->
<div class="overlay" id="mod-out">
    <div class="modal">
        <div class="mod-hd"><h3 id="out-mod-ttl">Tambah Outlet</h3><button class="mod-x" onclick="closeMod('mod-out')">✕</button></div>
        <div class="mod-bd">
            <input type="hidden" id="o-id">
            <div class="fr">
                <div class="mfg"><label>Nama Cabang *</label><input type="text" id="o-nama" placeholder="cth. Cabang Sei Beduk"></div>
                <div class="mfg"><label>Nomor Telepon</label><input type="text" id="o-telp" placeholder="0811-7788-990"></div>
            </div>
            <div class="mfg"><label>Alamat Lengkap *</label><textarea id="o-alamat" placeholder="Jl. Sei Beduk Raya No. 47…"></textarea></div>
            <div class="mfg"><label>Jam Operasional</label><input type="text" id="o-jam" placeholder="cth. Senin–Minggu 10:00–22:00"></div>
        </div>
        <div class="mod-ft">
            <button class="btn" style="background:#eee;color:#333" onclick="closeMod('mod-out')">Batal</button>
            <button class="btn btn-p" onclick="saveOut()">💾 Simpan</button>
        </div>
    </div>
</div>

<div id="toast"></div>

<!-- ════════════════════════════════════════════════════════
     JAVASCRIPT
════════════════════════════════════════════════════════ -->
<script>
const API = '../api.php';

/* ── UTILS ─────────────────────────────────────────────────── */
function esc(s){ return String(s||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

function toast(msg, type='ok'){
    const t=document.getElementById('toast');
    t.textContent=msg; t.className='show '+type;
    setTimeout(()=>t.className='',3000);
}

function openMod(id){ document.getElementById(id).classList.add('open'); }
function closeMod(id){ document.getElementById(id).classList.remove('open'); }
document.querySelectorAll('.overlay').forEach(o=>o.addEventListener('click',e=>{ if(e.target===o) o.classList.remove('open'); }));

async function api(r, opts={}){
    const res = await fetch(API+'?r='+r, opts);
    return res.json();
}

function rupiah(n){ return 'Rp '+Number(n).toLocaleString('id-ID'); }

/* ── LOGIN ──────────────────────────────────────────────────── */
document.getElementById('l-pass').addEventListener('keydown', e => { if(e.key==='Enter') doLogin(); });

async function doLogin(){
    const user = document.getElementById('l-user').value.trim();
    const pass = document.getElementById('l-pass').value;
    const err  = document.getElementById('login-err');
    const btn  = document.getElementById('login-btn');
    err.style.display='none';
    if(!user||!pass){ err.textContent='⚠️ Username dan password wajib diisi.'; err.style.display='block'; return; }
    btn.disabled=true; btn.textContent='Memproses…';
    const res = await api('admin_login',{ method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({username:user,password:pass}) });
    btn.disabled=false; btn.textContent='Masuk →';
    if(res.success){
        document.getElementById('nama-admin').textContent = res.data.nama;
        document.getElementById('screen-login').style.display='none';
        document.getElementById('screen-dash').style.display='block';
        loadStats();
    } else {
        err.textContent = '⚠️ '+res.message;
        err.style.display='block';
    }
}

/* ── LOGOUT ─────────────────────────────────────────────────── */
async function doLogout(){
    if(!confirm('Yakin ingin keluar?')) return;
    await api('admin_logout');
    document.getElementById('screen-dash').style.display='none';
    document.getElementById('screen-login').style.display='flex';
    document.getElementById('l-user').value='';
    document.getElementById('l-pass').value='';
}

/* ── PANEL SWITCH ───────────────────────────────────────────── */
const TITLES = {dashboard:'Dashboard',menu:'Kelola Menu',galeri:'Kelola Galeri',outlet:'Kelola Outlet',ulasan:'Kelola Ulasan'};
function goPanel(name, el){
    document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));
    document.querySelectorAll('.sb-item').forEach(i=>i.classList.remove('active'));
    document.getElementById('panel-'+name).classList.add('active');
    if(el) el.classList.add('active');
    document.getElementById('page-ttl').textContent = TITLES[name]||name;
    if(name==='dashboard') loadStats();
    if(name==='menu')      loadMenu();
    if(name==='galeri')    loadGal();
    if(name==='outlet')    loadOut();
    if(name==='ulasan')    loadUl();
}

/* ── STATS ──────────────────────────────────────────────────── */
async function loadStats(){
    const r = await api('admin_stats');
    if(!r.success) return;
    const d=r.data;
    document.getElementById('s-menu').textContent  = d.total_menu;
    document.getElementById('s-tsdia').textContent = d.tersedia;
    document.getElementById('s-gal').textContent   = d.total_gallery;
    document.getElementById('s-out').textContent   = d.total_outlet;
    document.getElementById('s-ul').textContent    = d.total_ulasan;
    document.getElementById('s-avg').textContent   = (d.avg_rating||'—')+'⭐';
}

/* ── MENU ───────────────────────────────────────────────────── */
async function loadMenu(){
    const r=await api('admin_menu_get');
    const tb=document.getElementById('menu-tb');
    if(!r.success||!r.data.length){ tb.innerHTML='<tr><td colspan="7" class="loading-state">Belum ada menu.</td></tr>'; return; }
    tb.innerHTML=r.data.map(m=>`
        <tr>
            <td>${m.gambar_menu?`<img class="td-img" src="../${m.gambar_menu}" alt="">`:'<div class="td-ph">🍢</div>'}</td>
            <td><strong>${esc(m.nama_sate)}</strong><br><small style="color:var(--mu)">${esc((m.deskripsi_menu||'').substring(0,50))}${(m.deskripsi_menu||'').length>50?'…':''}</small></td>
            <td><span class="tag br-tag">${esc(m.kategori)}</span></td>
            <td>${rupiah(m.harga)}</td>
            <td><span class="tag ${m.status_ketersediaan==='tersedia'?'ok-tag':'er-tag'}">${esc(m.status_ketersediaan)}</span></td>
            <td>${m.badge?`<span class="tag br-tag">${esc(m.badge)}</span>`:'—'}</td>
            <td><div class="acts">
                <button class="btn btn-w btn-sm" onclick='editMenu(${JSON.stringify(m)})'>✏️ Edit</button>
                <button class="btn btn-d btn-sm" onclick="delMenu(${m.id_menu},'${esc(m.nama_sate)}')">🗑️</button>
            </div></td>
        </tr>`).join('');
}

function openMenuMod(mode='add'){
    document.getElementById('menu-mod-ttl').textContent=mode==='add'?'Tambah Menu':'Edit Menu';
    if(mode==='add'){
        ['m-id','m-nama','m-desc','m-harga','m-badge'].forEach(id=>document.getElementById(id).value='');
        document.getElementById('m-kat').value='sate';
        document.getElementById('m-status').value='tersedia';
        document.getElementById('m-gambar').value='';
    }
    openMod('mod-menu');
}

function editMenu(m){
    openMenuMod('edit');
    document.getElementById('m-id').value    =m.id_menu;
    document.getElementById('m-nama').value  =m.nama_sate;
    document.getElementById('m-kat').value   =m.kategori;
    document.getElementById('m-desc').value  =m.deskripsi_menu||'';
    document.getElementById('m-harga').value =m.harga;
    document.getElementById('m-badge').value =m.badge||'';
    document.getElementById('m-status').value=m.status_ketersediaan;
    document.getElementById('m-gambar').value='';
}

async function saveMenu(){
    const id=document.getElementById('m-id').value;
    const fd=new FormData();
    fd.append('nama_sate', document.getElementById('m-nama').value.trim());
    fd.append('kategori',  document.getElementById('m-kat').value);
    fd.append('deskripsi', document.getElementById('m-desc').value.trim());
    fd.append('harga',     document.getElementById('m-harga').value);
    fd.append('badge',     document.getElementById('m-badge').value.trim());
    fd.append('status',    document.getElementById('m-status').value);
    const file=document.getElementById('m-gambar').files[0];
    if(file) fd.append('gambar',file);
    if(id) fd.append('id_menu',id);
    const r=await fetch(API+'?r='+(id?'admin_menu_edit':'admin_menu_add'),{method:'POST',body:fd}).then(x=>x.json());
    toast(r.message, r.success?'ok':'er');
    if(r.success){ closeMod('mod-menu'); loadMenu(); loadStats(); }
}

async function delMenu(id,nama){
    if(!confirm(`Hapus menu "${nama}"? Ulasan terkait juga akan terhapus.`)) return;
    const r=await api('admin_menu_del',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
    toast(r.message,r.success?'ok':'er');
    if(r.success){ loadMenu(); loadStats(); }
}

/* ── GALERI ─────────────────────────────────────────────────── */
async function loadGal(){
    const r=await api('admin_gallery_get');
    const g=document.getElementById('gal-grid');
    if(!r.success||!r.data.length){ g.innerHTML='<div class="loading-state">Belum ada foto galeri.</div>'; return; }
    g.innerHTML=r.data.map(x=>`
        <div class="gal-item">
            ${x.file_gambar?`<img src="../${x.file_gambar}" alt="">`:'<div class="gal-emoji">🖼️</div>'}
            <div class="gcap">${esc(x.keterangan||'Tanpa keterangan')}</div>
            <button class="gdel" onclick="delGal(${x.id_gallery})">🗑️ Hapus</button>
        </div>`).join('');
}

function openGalMod(){ document.getElementById('g-file').value=''; document.getElementById('g-ket').value=''; openMod('mod-gal'); }

async function saveGal(){
    const file=document.getElementById('g-file').files[0];
    if(!file){ toast('Pilih file gambar terlebih dahulu.','er'); return; }
    const fd=new FormData();
    fd.append('gambar',file);
    fd.append('keterangan',document.getElementById('g-ket').value.trim());
    const r=await fetch(API+'?r=admin_gallery_add',{method:'POST',body:fd}).then(x=>x.json());
    toast(r.message,r.success?'ok':'er');
    if(r.success){ closeMod('mod-gal'); loadGal(); loadStats(); }
}

async function delGal(id){
    if(!confirm('Hapus foto ini?')) return;
    const r=await api('admin_gallery_del',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
    toast(r.message,r.success?'ok':'er');
    if(r.success){ loadGal(); loadStats(); }
}

/* ── OUTLET ─────────────────────────────────────────────────── */
async function loadOut(){
    const r=await api('admin_outlet_get');
    const tb=document.getElementById('out-tb');
    if(!r.success||!r.data.length){ tb.innerHTML='<tr><td colspan="5" class="loading-state">Belum ada outlet.</td></tr>'; return; }
    tb.innerHTML=r.data.map(o=>`
        <tr>
            <td><strong>${esc(o.nama_cabang)}</strong></td>
            <td style="max-width:200px;font-size:12px">${esc(o.alamat_lengkap)}</td>
            <td>${esc(o.jam_operasional||'—')}</td>
            <td>${esc(o.nomor_telepon||'—')}</td>
            <td><div class="acts">
                <button class="btn btn-w btn-sm" onclick='editOut(${JSON.stringify(o)})'>✏️ Edit</button>
                <button class="btn btn-d btn-sm" onclick="delOut(${o.id_outlet},'${esc(o.nama_cabang)}')">🗑️</button>
            </div></td>
        </tr>`).join('');
}

function openOutMod(mode='add'){
    document.getElementById('out-mod-ttl').textContent=mode==='add'?'Tambah Outlet':'Edit Outlet';
    if(mode==='add') ['o-id','o-nama','o-telp','o-alamat','o-jam'].forEach(id=>document.getElementById(id).value='');
    openMod('mod-out');
}

function editOut(o){
    openOutMod('edit');
    document.getElementById('o-id').value    =o.id_outlet;
    document.getElementById('o-nama').value  =o.nama_cabang;
    document.getElementById('o-telp').value  =o.nomor_telepon||'';
    document.getElementById('o-alamat').value=o.alamat_lengkap;
    document.getElementById('o-jam').value   =o.jam_operasional||'';
}

async function saveOut(){
    const id=document.getElementById('o-id').value;
    const body={
        nama_cabang:    document.getElementById('o-nama').value.trim(),
        alamat_lengkap: document.getElementById('o-alamat').value.trim(),
        jam_operasional:document.getElementById('o-jam').value.trim(),
        nomor_telepon:  document.getElementById('o-telp').value.trim(),
    };
    if(id) body.id_outlet=id;
    const r=await api(id?'admin_outlet_edit':'admin_outlet_add',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});
    toast(r.message,r.success?'ok':'er');
    if(r.success){ closeMod('mod-out'); loadOut(); loadStats(); }
}

async function delOut(id,nama){
    if(!confirm(`Hapus outlet "${nama}"?`)) return;
    const r=await api('admin_outlet_del',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
    toast(r.message,r.success?'ok':'er');
    if(r.success){ loadOut(); loadStats(); }
}

/* ── ULASAN ─────────────────────────────────────────────────── */
async function loadUl(){
    const r=await api('admin_ulasan_get');
    const tb=document.getElementById('ul-tb');
    if(!r.success||!r.data.length){ tb.innerHTML='<tr><td colspan="6" class="loading-state">Belum ada ulasan.</td></tr>'; return; }
    tb.innerHTML=r.data.map(u=>`
        <tr>
            <td><strong>${esc(u.nama_pelanggan)}</strong></td>
            <td>${esc(u.nama_sate)}</td>
            <td><span class="star-gold">${'⭐'.repeat(Number(u.rating))}</span> <small>(${u.rating}/5)</small></td>
            <td style="max-width:200px;font-size:12px;color:var(--mu)">${esc((u.ulasan_teks||'—').substring(0,80))}${(u.ulasan_teks||'').length>80?'…':''}</td>
            <td style="font-size:12px">${u.tanggal_ulasan}</td>
            <td><button class="btn btn-d btn-sm" onclick="delUl(${u.id_ulasan},'${esc(u.nama_pelanggan)}')">🗑️ Hapus</button></td>
        </tr>`).join('');
}

async function delUl(id,nama){
    if(!confirm(`Hapus ulasan dari "${nama}"?`)) return;
    const r=await api('admin_ulasan_del',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})});
    toast(r.message,r.success?'ok':'er');
    if(r.success){ loadUl(); loadStats(); }
}

/* ── CEK SESI (jika sudah login sebelumnya di tab lain) ────── */
(async()=>{
    const r=await api('admin_check');
    if(r.success){
        document.getElementById('nama-admin').textContent=r.data.nama;
        document.getElementById('screen-login').style.display='none';
        document.getElementById('screen-dash').style.display='block';
        loadStats();
    }
})();
</script>
</body>
</html>
