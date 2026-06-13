<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sate Sabar Menanti | Galeri & Lokasi</title>
<link rel="stylesheet" href="style.css">
<style>
.gallery-grid-db { display:grid; grid-template-columns:repeat(3,1fr); gap:.75rem; }
.gallery-db-item { aspect-ratio:1; border-radius:8px; overflow:hidden; background:var(--cream-dark); position:relative; cursor:pointer; }
.gallery-db-item img { width:100%; height:100%; object-fit:cover; transition:transform .25s; }
.gallery-db-item:hover img { transform:scale(1.06); }
.gallery-db-item .cap { position:absolute; bottom:0; left:0; right:0; background:rgba(0,0,0,.5); color:#fff; font-size:11px; padding:.3rem .5rem; }
.gallery-emoji { display:flex; align-items:center; justify-content:center; font-size:3rem; height:100%; }
.outlet-card { background:var(--cream-dark); border-radius:10px; padding:1.25rem; border-left:4px solid var(--ember); margin-bottom:1rem; }
.outlet-card h4 { font-family:'Playfair Display',serif; color:var(--brown); margin-bottom:.75rem; }
</style>
</head>
<body>

<nav>
    <div class="logo">
        <img src="sate_logo.jpg" alt="Logo">
        Sate Sabar Menanti
    </div>
    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="menu.php">Menu</a>
        <a href="galeri.php" class="active">Galeri & Lokasi</a>
        <a href="ulasan.php">Ulasan</a>
    </div>
</nav>

<main>
    <div class="info-section">
        <h2 class="section-title">Galeri & <span>Lokasi</span></h2>
        <div class="info-grid">

            <!-- GALERI -->
            <div>
                <h3 style="font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--brown);margin-bottom:1rem">Galeri Warung</h3>
                <div class="gallery-grid-db" id="gallery-grid">
                    <div style="grid-column:1/-1;text-align:center;padding:2rem;color:var(--text-muted)">⏳ Memuat galeri…</div>
                </div>
            </div>

            <!-- OUTLET & INFO -->
            <div style="display:flex;flex-direction:column;gap:1rem">
                <div id="outlets-wrap">
                    <div style="text-align:center;padding:2rem;color:var(--text-muted)">⏳ Memuat outlet…</div>
                </div>
                <div class="info-card">
                    <h3>🚚 Layanan</h3>
                    <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.25rem">
                        <span class="service-tag">Makan di Tempat</span>
                        <span class="service-tag">Bawa Pulang</span>
                        <span class="service-tag">GoFood / GrabFood</span>
                        <span class="service-tag">Pesanan Catering</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<script>
async function loadGaleri() {
    try {
        const res  = await fetch('api.php?r=galeri');
        const data = await res.json();
        if (!data.success) return;

        // GALERI
        const grid = document.getElementById('gallery-grid');
        const gals = data.data.galleries;
        if (!gals.length) {
            grid.innerHTML = '<div style="grid-column:1/-1;text-align:center;color:var(--text-muted);padding:1rem">Belum ada foto galeri.</div>';
        } else {
            grid.innerHTML = gals.map(g => `
                <div class="gallery-db-item">
                    ${g.file_gambar
                        ? `<img src="${g.file_gambar}" alt="${g.keterangan||''}"><div class="cap">${g.keterangan||''}</div>`
                        : '<div class="gallery-emoji">🍢</div>'}
                </div>`).join('');
        }

        // OUTLET
        const wrap = document.getElementById('outlets-wrap');
        const outs = data.data.outlets;
        if (!outs.length) {
            wrap.innerHTML = '<div style="text-align:center;color:var(--text-muted)">Belum ada data outlet.</div>';
        } else {
            wrap.innerHTML = outs.map(o => `
                <div class="outlet-card">
                    <h4>📍 ${o.nama_cabang}</h4>
                    <div class="info-row"><span class="info-label">Alamat</span><div class="info-val">${o.alamat_lengkap}</div></div>
                    ${o.jam_operasional ? `<div class="info-row"><span class="info-label">Jam Buka</span><div class="info-val">${o.jam_operasional}</div></div>` : ''}
                    ${o.nomor_telepon   ? `<div class="info-row"><span class="info-label">Telepon / WA</span><div class="info-val">${o.nomor_telepon}</div></div>` : ''}
                </div>`).join('');
        }
    } catch(e) {
        document.getElementById('gallery-grid').innerHTML = '<div style="grid-column:1/-1;color:var(--text-muted);text-align:center">❌ Gagal memuat data.</div>';
    }
}
loadGaleri();
</script>
</body>
</html>
