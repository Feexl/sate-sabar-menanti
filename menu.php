<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sate Sabar Menanti | Menu</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="logo">
        <img src="sate_logo.jpg" alt="Logo Sate Sabar Menanti">
        Sate Sabar Menanti
    </div>
    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="menu.php" class="active">Menu</a>
        <a href="galeri.php">Galeri & Lokasi</a>
        <a href="ulasan.php">Ulasan</a>
    </div>
</nav>

<main>
    <div class="menu-header">
        <h2>Menu Pilihan</h2>
        <p style="font-size:13px;color:var(--text-muted);margin-top:.25rem">Semua sate menggunakan daging segar pilihan, dipanggang langsung saat dipesan.</p>
        <div class="menu-filters">
            <button class="filter-btn active" data-cat="all">Semua</button>
            <button class="filter-btn" data-cat="sate">Sate</button>
            <button class="filter-btn" data-cat="lontong">Lontong & Nasi</button>
            <button class="filter-btn" data-cat="minuman">Minuman</button>
        </div>
    </div>

    <div class="menu-grid" id="menu-grid">
        <div class="loading-state">⏳ Memuat menu…</div>
    </div>
</main>

<script>
const EMOJI_MAP = {sate:'🍢',lontong:'🍱',minuman:'🧊'};
let allMenus = [];

const BADGES_COLOR = {
    'Terlaris':'#e8f5e9;color:#2e7d32',
    'Premium':'#fff3e0;color:#e65100',
    'Pedas':'#fce4ec;color:#c62828',
    'Spesial':'#e3f2fd;color:#1565c0',
    'Rekomendasi':'#f3e5f5;color:#6a1b9a',
    'Segar':'#e0f2f1;color:#00695c',
};

async function loadMenu(cat='all') {
    const grid = document.getElementById('menu-grid');
    grid.innerHTML = '<div class="loading-state">⏳ Memuat menu…</div>';
    try {
        const url = cat === 'all' ? 'api.php?r=menus' : `api.php?r=menus&kategori=${cat}`;
        const res = await fetch(url);
        const data = await res.json();
        if (!data.success || !data.data.length) {
            grid.innerHTML = '<div class="empty-state">😔 Tidak ada menu pada kategori ini.</div>';
            return;
        }
        allMenus = data.data;
        grid.innerHTML = data.data.map(m => {
            const harga = 'Rp ' + Number(m.harga).toLocaleString('id-ID');
            const emoji = EMOJI_MAP[m.kategori] || '🍢';
            const imgHtml = m.gambar_menu
                ? `<img src="${m.gambar_menu}" alt="${m.nama_sate}" style="width:100%;height:100%;object-fit:cover">`
                : `<span style="font-size:64px">${emoji}</span>`;
            const badgeStyle = BADGES_COLOR[m.badge] ? `background:#${BADGES_COLOR[m.badge].split(';')[0].replace('background:#','')};${BADGES_COLOR[m.badge].split(';')[1]||''}` : '';
            const badgeHtml  = m.badge ? `<span class="menu-badge" style="${badgeStyle}">${m.badge}</span>` : '';
            return `
            <div class="menu-card">
                <div class="menu-img">${imgHtml}</div>
                <div class="menu-body">
                    <div class="menu-name">${m.nama_sate}</div>
                    <div class="menu-desc">${m.deskripsi_menu || ''}</div>
                    <div class="menu-footer">
                        <span class="menu-price">${harga}</span>
                        ${badgeHtml}
                    </div>
                </div>
            </div>`;
        }).join('');
    } catch(e) {
        grid.innerHTML = '<div class="empty-state">❌ Gagal memuat menu. Periksa koneksi server.</div>';
    }
}

// Filter buttons
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        loadMenu(btn.dataset.cat);
    });
});

loadMenu();
</script>
</body>
</html>
