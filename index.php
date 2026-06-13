<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sate Sabar Menanti | Beranda</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="logo">
        <img src="sate_sate.png" alt="Logo Sate Sabar Menanti">
        Sate Sabar Menanti
    </div>
    <div class="nav-links">
        <a href="index.php" class="active">Beranda</a>
        <a href="menu.php">Menu</a>
        <a href="galeri.php">Galeri & Lokasi</a>
        <a href="ulasan.php">Ulasan</a>
    </div>
</nav>

<main>
    <div class="hero">
        <div class="hero-eyebrow">Sejak 1998 · Batam, Kepulauan Riau</div>
        <h1>Sate yang <em>Sabar</em><br>Selalu <em>Menanti</em></h1>
        <p class="hero-sub">Dipanggang pelan di atas arang kayu pilihan, bumbu kacang kami diracik turun-temurun sejak dua generasi.</p>
        <a href="menu.php" class="hero-cta">Lihat Menu →</a>
    </div>

    <div class="badges">
        <div class="badge">🏆 Kuliner Terpilih Batam 2023</div>
        <div class="badge">🔥 Arang Kayu Asli</div>
        <div class="badge">🕒 Buka Setiap Hari</div>
        <div class="badge">👥 Melayani Pesanan Acara</div>
    </div>

    <div class="section">
        <h2 class="section-title">Cerita <span>Kami</span></h2>
        <div class="story-grid">
            <div class="story-text">
                <p>Sate Sabar Menanti lahir dari dapur sederhana seorang ibu di kampung Sei Beduk, Batam. Pak Hasan, sang pendiri, memulai usaha ini dengan satu gerobak dan resep kacang warisan neneknya.</p>
                <p>Nama "Sabar Menanti" bukan sekadar nama — ia adalah filosofi. Daging sate kami direndam bumbu minimal 4 jam, dipanggang perlahan agar matang sempurna. Pembeli yang sabar menanti akan mendapat yang terbaik.</p>
                <p>Kini, usaha ini dijalankan oleh generasi kedua bersama tim yang berdedikasi, melayani ratusan pelanggan setiap harinya.</p>
            </div>
            <div class="story-card">
                <h3>Pencapaian Kami</h3>
                <p style="font-size:13px;opacity:.8;line-height:1.6">Lebih dari dua dekade melayani warga Batam dengan cinta dan konsistensi rasa.</p>
                <div class="story-stats">
                    <div class="stat-item"><div class="stat-num">1998</div><div class="stat-label">Tahun Berdiri</div></div>
                    <div class="stat-item"><div class="stat-num">200+</div><div class="stat-label">Porsi/Hari</div></div>
                    <div class="stat-item"><div class="stat-num" id="jml-menu">—</div><div class="stat-label">Varian Sate</div></div>
                    <div class="stat-item"><div class="stat-num" id="avg-rating">—</div><div class="stat-label">Rating Rata-rata</div></div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Ambil stat dari database
fetch('api.php?r=ulasan').then(r=>r.json()).then(d=>{
    if(d.success){ document.getElementById('avg-rating').textContent = (d.data.avg||'—')+'★'; }
});
// fetch('api.php?r=menus').then(r=>r.json()).then(d=>{
//     if(d.success){ document.getElementById('jml-menu').textContent = d.data.length; }
// });

fetch('api.php?r=menus&kategori=sate').then(r=>r.json()).then(d=>{
    if(d.success && Array.isArray(d.data)){ 
        document.getElementById('jml-menu').textContent = d.data.length; 
    }
});
</script>
</body>
</html>
