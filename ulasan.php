<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sate Sabar Menanti | Ulasan</title>
<link rel="stylesheet" href="style.css">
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
        <a href="galeri.php">Galeri & Lokasi</a>
        <a href="ulasan.php" class="active">Ulasan</a>
    </div>
</nav>

<main>
    <div class="feedback-section">
        <h2 class="section-title">Ulasan <span>Pelanggan</span></h2>
        <div class="feedback-wrap">

            <!-- FORM KIRIM ULASAN -->
            <div>
                <div class="form-card">
                    <h3>Tulis Ulasan Anda</h3>
                    <div class="form-group">
                        <label>Nama Anda</label>
                        <input type="text" id="f-name" placeholder="Contoh: Budi Santoso">
                    </div>
                    <div class="form-group">
                        <label>Menu yang Dipesan</label>
                        <select id="f-menu">
                            <option value="">-- Pilih menu --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Penilaian</label>
                        <div class="star-rating" id="stars">
                            <span data-val="1">⭐</span>
                            <span data-val="2">⭐</span>
                            <span data-val="3">⭐</span>
                            <span data-val="4">⭐</span>
                            <span data-val="5">⭐</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Komentar</label>
                        <textarea id="f-comment" placeholder="Ceritakan pengalaman makan Anda di sini…"></textarea>
                    </div>
                    <button class="submit-btn" id="submit-btn" onclick="submitFeedback()">Kirim Ulasan</button>
                    <div class="success-msg" id="success-msg">✅ Terima kasih! Ulasan Anda berhasil dikirim.</div>
                    <div class="success-msg" id="error-msg" style="background:#fff3f3;border:1px solid #f5c6c6;color:#9b2c2c;display:none">⚠️ <span id="err-text"></span></div>
                </div>
            </div>

            <!-- DAFTAR ULASAN -->
            <div class="reviews-panel">
                <h3>Ulasan Terbaru</h3>
                <div id="rating-summary"></div>
                <div id="reviews-list"><div class="loading-state">⏳ Memuat ulasan…</div></div>
            </div>

        </div>
    </div>
</main>

<script>
let selectedRating = 0;

// Star rating
document.querySelectorAll('#stars span').forEach(s => {
    s.addEventListener('click', () => {
        selectedRating = parseInt(s.dataset.val);
        document.querySelectorAll('#stars span').forEach((sp,i) => {
            sp.classList.toggle('active', i < selectedRating);
        });
    });
});

// Load ulasan dari database
async function loadUlasan() {
    try {
        const res  = await fetch('api.php?r=ulasan');
        const data = await res.json();
        if (!data.success) return;

        // Isi dropdown menu
        const sel = document.getElementById('f-menu');
        sel.innerHTML = '<option value="">-- Pilih menu --</option>';
        (data.data.menus || []).forEach(m => {
            sel.innerHTML += `<option value="${m.id_menu}">${m.nama_sate}</option>`;
        });

        // Rating summary
        const avg   = data.data.avg || 0;
        const total = data.data.total || 0;
        document.getElementById('rating-summary').innerHTML = total ? `
            <div class="rating-summary">
                <div class="rating-big">${avg}</div>
                <div>
                    <div class="rating-stars-big">${'⭐'.repeat(Math.round(avg))}</div>
                    <div class="rating-info">${total} ulasan pelanggan</div>
                </div>
            </div>` : '';

        // Daftar ulasan
        const list = document.getElementById('reviews-list');
        const rows = data.data.ulasan || [];
        if (!rows.length) {
            list.innerHTML = '<div class="empty-state">Belum ada ulasan. Jadilah yang pertama! 🙏</div>';
            return;
        }
        list.innerHTML = rows.map(u => `
            <div class="review-card">
                <div class="review-header">
                    <span class="reviewer-name">${u.nama_pelanggan}</span>
                    <span class="review-date">${u.tanggal_ulasan}</span>
                </div>
                <div class="review-stars">${'⭐'.repeat(u.rating)}</div>
                <div class="review-menu">${u.nama_sate}</div>
                <div class="review-text">${u.ulasan_teks || ''}</div>
            </div>`).join('');
    } catch(e) {
        document.getElementById('reviews-list').innerHTML = '<div class="empty-state">❌ Gagal memuat ulasan.</div>';
    }
}

async function submitFeedback() {
    const nama   = document.getElementById('f-name').value.trim();
    const id_menu= document.getElementById('f-menu').value;
    const rating = selectedRating;
    const teks   = document.getElementById('f-comment').value.trim();

    document.getElementById('success-msg').style.display = 'none';
    document.getElementById('error-msg').style.display   = 'none';

    if (!nama)    { showErr('Nama tidak boleh kosong.'); return; }
    if (!id_menu) { showErr('Pilih menu yang dipesan.'); return; }
    if (!rating)  { showErr('Pilih penilaian bintang.'); return; }

    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.textContent = 'Mengirim…';

    try {
        const res  = await fetch('api.php?r=ulasan_post', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({id_menu, nama_pelanggan:nama, rating, ulasan_teks:teks})
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('success-msg').style.display = 'block';
            document.getElementById('f-name').value    = '';
            document.getElementById('f-comment').value = '';
            document.getElementById('f-menu').value    = '';
            selectedRating = 0;
            document.querySelectorAll('#stars span').forEach(s => s.classList.remove('active'));
            loadUlasan();
        } else {
            showErr(data.message);
        }
    } catch(e) {
        showErr('Gagal mengirim ulasan. Periksa koneksi server.');
    }
    btn.disabled = false;
    btn.textContent = 'Kirim Ulasan';
}

function showErr(msg) {
    document.getElementById('err-text').textContent = msg;
    document.getElementById('error-msg').style.display = 'block';
}

loadUlasan();
</script>
</body>
</html>
