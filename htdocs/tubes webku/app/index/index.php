<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RS Grin Medika — Sistem Informasi Rumah Sakit</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Plus Jakarta Sans',Arial,sans-serif;color:#0f172a;background:#f8fffe;}
a{text-decoration:none;}

/* ===== HEADER ===== */
header{
    position:sticky;top:0;z-index:50;
    background:rgba(255,255,255,0.92);
    backdrop-filter:blur(10px);
    border-bottom:1px solid #e2e8f0;
    display:flex;align-items:center;justify-content:space-between;
    padding:16px 6%;
}
.brand{display:flex;align-items:center;gap:12px;}
.brand-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#059669,#0d9488);display:flex;align-items:center;justify-content:center;font-size:22px;}
.brand h1{font-size:18px;font-weight:800;color:#065f46;}
.brand span{font-size:11px;color:#64748b;display:block;}
header nav a{margin-left:26px;font-size:14px;font-weight:600;color:#334155;}
header nav a:hover{color:#059669;}
.btn-login-nav{background:linear-gradient(135deg,#047857,#10b981);color:#fff !important;padding:10px 22px;border-radius:10px;}

/* ===== HERO ===== */
.hero{
    display:flex;align-items:center;gap:48px;
    padding:70px 6%;max-width:1280px;margin:0 auto;
    flex-wrap:wrap;
}
.hero-text{flex:1;min-width:300px;}
.eyebrow{font-size:12px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:14px;}
.hero h2{font-size:40px;font-weight:800;line-height:1.2;color:#0f172a;margin-bottom:18px;}
.hero h2 em{font-style:normal;background:linear-gradient(90deg,#059669,#34d399);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.hero p{font-size:15px;color:#475569;line-height:1.8;margin-bottom:28px;max-width:480px;}
.hero-actions a{display:inline-block;padding:14px 28px;border-radius:12px;font-size:14px;font-weight:700;margin-right:14px;}
.btn-primary{background:linear-gradient(135deg,#047857,#10b981);color:#fff;box-shadow:0 12px 32px rgba(5,150,105,0.3);}
.btn-outline{border:1.5px solid #cbd5e1;color:#334155;}
.hero-img{flex:1;min-width:300px;}
.hero-img img{width:100%;border-radius:24px;box-shadow:0 30px 80px rgba(5,150,105,0.18);}

/* ===== STATS ===== */
.stats{display:flex;justify-content:center;gap:0;flex-wrap:wrap;background:#fff;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;}
.stat{flex:1;min-width:160px;text-align:center;padding:32px 20px;border-right:1px solid #e2e8f0;}
.stat:last-child{border-right:none;}
.stat .num{font-size:30px;font-weight:800;color:#047857;}
.stat .label{font-size:12px;color:#64748b;margin-top:4px;font-weight:600;}

/* ===== LAYANAN ===== */
.section{padding:70px 6%;max-width:1280px;margin:0 auto;}
.section-head{text-align:center;margin-bottom:44px;}
.section-head h2{font-size:30px;font-weight:800;color:#0f172a;}
.section-head p{font-size:14px;color:#64748b;margin-top:10px;}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:24px;}
.card{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:28px;box-shadow:0 2px 16px rgba(5,150,105,0.06);}
.card img{width:100%;height:160px;object-fit:cover;border-radius:12px;margin-bottom:18px;}
.card h3{font-size:16px;font-weight:700;margin-bottom:8px;}
.card p{font-size:13px;color:#64748b;line-height:1.7;}

/* ===== CTA ===== */
.cta{background:linear-gradient(135deg,#065f46,#059669);border-radius:28px;margin:0 6% 70px;padding:56px 6%;text-align:center;color:#fff;}
.cta h2{font-size:28px;font-weight:800;margin-bottom:14px;}
.cta p{font-size:14px;color:rgba(255,255,255,0.85);margin-bottom:26px;}
.cta a{display:inline-block;background:#fff;color:#047857;padding:14px 32px;border-radius:12px;font-weight:700;font-size:14px;}

/* ===== FOOTER ===== */
footer{background:#0b3b2d;color:rgba(255,255,255,0.75);padding:48px 6% 24px;}
.footer-top{display:flex;justify-content:space-between;flex-wrap:wrap;gap:32px;padding-bottom:32px;border-bottom:1px solid rgba(255,255,255,0.12);}
.footer-col h4{color:#fff;font-size:14px;font-weight:700;margin-bottom:14px;}
.footer-col p,.footer-col a{display:block;font-size:13px;color:rgba(255,255,255,0.65);margin-bottom:8px;}
.footer-col a:hover{color:#34d399;}
.footer-bottom{text-align:center;font-size:12px;color:rgba(255,255,255,0.5);padding-top:20px;}

@media(max-width:780px){
    header nav{display:none;}
    .hero{padding:50px 6%;}
}
</style>
</head>
<body>

<!-- ===================== HEADER ===================== -->
<header>
    <div class="brand">
        <div class="brand-icon">🏥</div>
        <div>
            <h1>RS Grin Medika</h1>
            <span>Sistem Informasi Rumah Sakit</span>
        </div>
    </div>
    <nav>
        <a href="#layanan">Layanan</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="../auth/register.php">Daftar</a>
        <a href="../auth/login.php" class="btn-login-nav">Masuk →</a>
    </nav>
</header>

<!-- ===================== HERO ===================== -->
<section class="hero">
    <div class="hero-text">
        <div class="eyebrow">Rumah Sakit Unggulan &middot; Terakreditasi KARS Paripurna</div>
        <h2>Layanan <em>Kesehatan</em> Terbaik untuk Keluarga Anda</h2>
        <p>RS Grin Medika menghadirkan sistem informasi rumah sakit digital yang memudahkan pasien, dokter, dan admin dalam mengelola data rekam medis secara cepat, aman, dan terpercaya.</p>
        <div class="hero-actions">
            <a href="../auth/login.php" class="btn-primary">Masuk ke Sistem</a>
            <a href="../auth/register.php" class="btn-outline">Daftar Akun Baru</a>
        </div>
    </div>
    <div class="hero-img">
        <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=900&q=80" alt="Tim medis RS Grin Medika">
    </div>
</section>

<!-- ===================== STATS ===================== -->
<div class="stats">
    <div class="stat"><div class="num">50+</div><div class="label">Dokter Spesialis</div></div>
    <div class="stat"><div class="num">24 Jam</div><div class="label">Layanan IGD</div></div>
    <div class="stat"><div class="num">200+</div><div class="label">Tempat Tidur</div></div>
    <div class="stat"><div class="num">10rb+</div><div class="label">Pasien Terlayani</div></div>
</div>

<!-- ===================== LAYANAN ===================== -->
<section class="section" id="layanan">
    <div class="section-head">
        <h2>Layanan Kami</h2>
        <p>Beberapa layanan unggulan yang tersedia di RS Grin Medika</p>
    </div>
    <div class="cards">
        <div class="card">
            <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=500&q=80" alt="Rekam medis digital">
            <h3>🩺 Rekam Medis Digital</h3>
            <p>Riwayat pemeriksaan pasien tersimpan rapi dan dapat diakses kapan saja oleh dokter yang menangani.</p>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1551601651-2a8555f1a136?w=500&q=80" alt="Dashboard rumah sakit">
            <h3>📊 Dashboard Real-time</h3>
            <p>Admin dapat memantau data pasien, dokter, dan jadwal pemeriksaan secara langsung dalam satu dashboard.</p>
        </div>
        <div class="card">
            <img src="https://images.unsplash.com/photo-1576765608866-5b51046452be?w=500&q=80" alt="Keamanan data pasien">
            <h3>🔒 Keamanan Data</h3>
            <p>Setiap akun dilindungi dengan password terenkripsi dan sistem login berbasis sesi yang aman.</p>
        </div>
    </div>
</section>

<!-- ===================== TENTANG ===================== -->
<section class="section" id="tentang">
    <div class="section-head">
        <h2>Tentang RS Grin Medika</h2>
        <p>Melayani masyarakat dengan sepenuh hati sejak awal berdiri</p>
    </div>
    <p style="max-width:760px;margin:0 auto;text-align:center;color:#475569;font-size:14px;line-height:1.9;">
        RS Grin Medika adalah rumah sakit yang berkomitmen menghadirkan pelayanan kesehatan berkualitas
        dengan dukungan teknologi informasi modern. Melalui sistem ini, proses pendaftaran pasien,
        pemeriksaan dokter, hingga pengelolaan rekam medis dapat dilakukan secara digital, efisien, dan transparan
        bagi admin, dokter, maupun pasien.
    </p>
</section>

<!-- ===================== CTA ===================== -->
<div class="cta">
    <h2>Siap memulai?</h2>
    <p>Daftar sekarang dan rasakan kemudahan layanan kesehatan digital RS Grin Medika.</p>
    <a href="../auth/register.php">Daftar Sekarang</a>
</div>

<!-- ===================== FOOTER ===================== -->
<footer>
    <div class="footer-top">
        <div class="footer-col">
            <h4>RS Grin Medika</h4>
            <p>Sistem Informasi Rumah Sakit Digital</p>
            <p>Jl. Kesehatan No. 1, Makassar, Indonesia</p>
        </div>
        <div class="footer-col">
            <h4>Tautan</h4>
            <a href="#layanan">Layanan</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Daftar</a>
        </div>
        <div class="footer-col">
            <h4>Kontak</h4>
            <p>Telepon: (0411) 123-456</p>
            <p>Email: info@rsgrinmedika.id</p>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; 2025 RS Grin Medika &middot; Sistem Informasi Rumah Sakit
    </div>
</footer>

</body>
</html>
