<?php
session_start();
if(isset($_SESSION['login'])){
    if($_SESSION['role']=="admin") header("Location: ../admin/dashboard.php");
    elseif($_SESSION['role']=="dokter") header("Location: ../dokter/dashboard.php");
    else header("Location: ../pasien/dashboard.php");
    exit;
}
// Cookie: username yang diingat dari login sebelumnya ("Ingat Saya")
$remembered_username = $_COOKIE['remembered_username'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }

:root {
    --emerald: #059669;
    --emerald-dark: #047857;
    --emerald-light: #10b981;
    --teal: #0d9488;
    --mint: #a7f3d0;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    background: #071a28;
}

/* ===== HOSPITAL BACKGROUND — estetik & simetris, senada tema hijau ===== */
.bg-photo {
    position: fixed; inset: 0; z-index: 0;
    background: url('https://images.unsplash.com/photo-1629410484397-a4dcd74088a0?w=1920&q=85&fit=crop&auto=format') center/cover no-repeat;
}
.bg-photo::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(
        150deg,
        rgba(6,95,70,0.50) 0%,
        rgba(4,120,87,0.52) 40%,
        rgba(3,20,20,0.80) 100%
    );
}

.bg-grid {
    position: fixed; inset: 0; z-index: 1;
    background-image: linear-gradient(rgba(5,150,105,0.05) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(5,150,105,0.05) 1px, transparent 1px);
    background-size: 50px 50px;
}

/* Floating particles */
.particle {
    position: fixed; border-radius: 50%; pointer-events: none; z-index: 2;
    background: rgba(167,243,208,0.35);
    animation: particle-rise linear infinite;
}
@keyframes particle-rise {
    0% { transform: translateY(100vh) scale(0); opacity: 0; }
    10% { opacity: 1; }
    90% { opacity: 0.4; }
    100% { transform: translateY(-10vh) scale(1); opacity: 0; }
}

/* ===== MAIN LAYOUT ===== */
.page-wrapper {
    position: relative; z-index: 10;
    width: 100%; max-width: 1100px;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}

.main-card {
    display: flex;
    width: 100%;
    max-width: 1000px;
    min-height: 600px;
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 40px 120px rgba(0,0,0,0.7), 0 0 0 1px rgba(255,255,255,0.08);
}

/* ===== LEFT INFO PANEL ===== */
.info-panel {
    flex: 1;
    padding: 52px 44px;
    background: rgba(5, 25, 40, 0.68);
    backdrop-filter: blur(20px);
    border-right: 1px solid rgba(255,255,255,0.10);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}
.info-panel::before {
    content: '';
    position: absolute;
    top: -100px; right: -100px;
    width: 350px; height: 350px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(5,150,105,0.18) 0%, transparent 70%);
    pointer-events: none;
}

.hospital-brand {
    display: flex; align-items: center; gap: 16px;
    position: relative; z-index: 1;
}
.brand-icon {
    width: 56px; height: 56px;
    background: linear-gradient(135deg, var(--emerald), var(--teal));
    border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px;
    box-shadow: 0 8px 32px rgba(5,150,105,0.5);
    flex-shrink: 0;
}
.brand-text h1 { font-size: 22px; font-weight: 800; color: white; letter-spacing: -0.3px; }
.brand-text span { font-size: 12px; color: rgba(255,255,255,0.5); font-weight: 400; }

.rs-info-section {
    position: relative; z-index: 1;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    margin: 32px 0;
}

.rs-headline { margin-bottom: 28px; }
.rs-headline .eyebrow {
    font-size: 11px; font-weight: 700;
    color: var(--emerald-light);
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 10px;
    display: flex; align-items: center; gap: 8px;
}
.rs-headline .eyebrow::before {
    content: ''; width: 24px; height: 2px;
    background: var(--emerald-light); border-radius: 2px;
}
.rs-headline h2 {
    font-size: 36px; font-weight: 800;
    color: white; line-height: 1.15;
    letter-spacing: -0.5px;
}
.rs-headline h2 em {
    font-style: normal;
    background: linear-gradient(90deg, var(--emerald-light), var(--mint));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}
.rs-headline p {
    margin-top: 12px;
    font-size: 14px; color: rgba(255,255,255,0.60);
    line-height: 1.7; max-width: 380px;
}

.rs-stats {
    display: flex; gap: 0;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 24px;
}
.rs-stat {
    flex: 1; padding: 16px 18px;
    border-right: 1px solid rgba(255,255,255,0.10);
    text-align: center;
}
.rs-stat:last-child { border-right: none; }
.rs-stat .num { font-size: 26px; font-weight: 800; color: white; line-height: 1; }
.rs-stat .num span { font-size: 14px; color: var(--emerald-light); }
.rs-stat .label { font-size: 11px; color: rgba(255,255,255,0.45); margin-top: 4px; font-weight: 500; }

.rs-features { display: flex; flex-direction: column; gap: 10px; }
.feature-row {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 16px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 12px;
    backdrop-filter: blur(10px);
    transition: background 0.2s;
}
.feature-row:hover { background: rgba(255,255,255,0.10); }
.feature-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; flex-shrink: 0;
}
.fi-green { background: rgba(5,150,105,0.30); }
.fi-teal  { background: rgba(13,148,136,0.30); }
.fi-mint  { background: rgba(16,185,129,0.25); }
.feature-text strong { font-size: 13px; color: white; font-weight: 600; display: block; }
.feature-text span { font-size: 12px; color: rgba(255,255,255,0.50); }

.accred-badge {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 8px 14px;
    background: linear-gradient(90deg, rgba(5,150,105,0.25), rgba(13,148,136,0.20));
    border: 1px solid rgba(16,185,129,0.35);
    border-radius: 100px;
    font-size: 12px; color: var(--mint); font-weight: 600;
    width: fit-content;
    position: relative; z-index: 1;
}

/* ===== RIGHT LOGIN PANEL ===== */
.login-panel {
    width: 420px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    padding: 52px 44px;
    background: rgba(255, 255, 255, 0.97);
    backdrop-filter: blur(30px);
}

.login-box { width: 100%; }

.login-header { text-align: center; margin-bottom: 36px; }
.login-avatar {
    width: 72px; height: 72px;
    background: linear-gradient(135deg, var(--emerald-dark), var(--emerald-light));
    border-radius: 22px;
    display: flex; align-items: center; justify-content: center;
    font-size: 34px;
    margin: 0 auto 18px;
    box-shadow: 0 12px 40px rgba(5,150,105,0.35);
}
.login-header h2 { font-size: 24px; font-weight: 800; color: #0f172a; }
.login-header p { font-size: 13px; color: #64748b; margin-top: 5px; }

.role-tabs {
    display: flex; gap: 6px;
    background: #f1f5f9;
    padding: 5px;
    border-radius: 12px;
    margin-bottom: 28px;
}
.role-tab {
    flex: 1; padding: 8px 6px;
    border-radius: 8px; font-size: 12px;
    font-weight: 600; text-align: center;
    color: #64748b; cursor: pointer;
    transition: all 0.2s;
    border: none; background: transparent;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.role-tab.active {
    background: white;
    color: var(--emerald-dark);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.error-box {
    background: #fef2f2; color: #b91c1c;
    padding: 12px 16px; border-radius: 12px;
    font-size: 13px; margin-bottom: 20px;
    border-left: 4px solid #ef4444;
    display: flex; align-items: center; gap: 8px;
}

.form-group { margin-bottom: 18px; }
.remember-row{
    display:flex; align-items:center; justify-content:space-between;
    margin-bottom: 18px; font-size: 13px; color:#475569;
}
.remember-row label{ display:flex; align-items:center; gap:8px; cursor:pointer; user-select:none; }
.remember-row input[type="checkbox"]{ width:16px; height:16px; accent-color: var(--emerald); cursor:pointer; }
.last-login-note{
    font-size: 11.5px; color:#94a3b8; text-align:center; margin-top:14px;
    background:#f8fafc; border-radius:8px; padding:8px 10px;
}
.form-label {
    display: block; font-size: 12px; font-weight: 700;
    color: #374151; margin-bottom: 7px;
    text-transform: uppercase; letter-spacing: 0.5px;
}
.input-wrap { position: relative; }
.input-icon {
    position: absolute; left: 14px; top: 50%;
    transform: translateY(-50%);
    font-size: 16px; color: #94a3b8;
    pointer-events: none;
}
.input-wrap input {
    width: 100%;
    padding: 13px 14px 13px 44px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    font-size: 14px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #0f172a;
    transition: all 0.2s;
    background: white;
}
.input-wrap input:focus {
    outline: none;
    border-color: var(--emerald);
    box-shadow: 0 0 0 4px rgba(5,150,105,0.1);
}

.btn-login {
    width: 100%; padding: 15px;
    background: linear-gradient(135deg, var(--emerald-dark), var(--emerald-light));
    color: white; border: none; border-radius: 12px;
    font-size: 15px; font-weight: 700;
    cursor: pointer; margin-top: 6px;
    transition: all 0.25s;
    font-family: 'Plus Jakarta Sans', sans-serif;
    letter-spacing: 0.3px;
    position: relative; overflow: hidden;
}
.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(5,150,105,0.4);
}
.btn-login:active { transform: translateY(0); }

.divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
    margin: 24px 0;
}

.register-link { text-align: center; font-size: 14px; color: #64748b; }
.register-link a { color: var(--emerald-dark); font-weight: 700; text-decoration: none; }
.register-link a:hover { text-decoration: underline; }

.footer-note { text-align: center; margin-top: 24px; font-size: 11px; color: #94a3b8; }

@media(max-width: 780px) {
    .info-panel { display: none; }
    .login-panel { width: 100%; padding: 40px 28px; }
    .main-card { border-radius: 20px; }
}

/* ===== TOAST POPUP (notifikasi melayang di atas layar) ===== */
.toast-container {
    position: fixed; top: 22px; left: 50%; transform: translateX(-50%);
    z-index: 9999; display: flex; flex-direction: column; gap: 10px;
    width: 92%; max-width: 440px; pointer-events: none;
}
.toast {
    pointer-events: auto; display: flex; align-items: center; gap: 10px;
    padding: 15px 18px; border-radius: 14px; font-size: 13.5px; font-weight: 600;
    background: #ffffff; box-shadow: 0 14px 36px rgba(4, 20, 15, 0.35);
    animation: toastIn 0.35s cubic-bezier(.34,1.56,.64,1), toastOut 0.4s ease 5s forwards;
}
.toast.toast-success { color: #15803d; border-left: 5px solid #16a34a; }
.toast.toast-error { color: #b91c1c; border-left: 5px solid #ef4444; }
.toast.toast-info { color: #0369a1; border-left: 5px solid #0ea5e9; }
.toast-msg { flex: 1; line-height: 1.4; }
.toast-close { background: none; border: none; cursor: pointer; font-size: 16px; color: inherit; opacity: 0.45; line-height: 1; padding: 2px; flex-shrink: 0; }
.toast-close:hover { opacity: 1; }
@keyframes toastIn { from { opacity: 0; transform: translateY(-20px) scale(0.95); } to { opacity: 1; transform: translateY(0) scale(1); } }
@keyframes toastOut { to { opacity: 0; transform: translateY(-14px) scale(0.97); } }
@media (max-width: 560px) { .toast-container { top: 12px; width: 94%; } }
</style>
</head>
<body>

<!-- Real Hospital Background -->
<div class="bg-photo"></div>
<div class="bg-grid"></div>

<!-- Floating particles -->
<script>
for(let i=0;i<10;i++){
    const p=document.createElement('div');
    p.className='particle';
    const s=Math.random()*4+2;
    p.style.cssText=`width:${s}px;height:${s}px;left:${Math.random()*100}%;animation-duration:${Math.random()*15+10}s;animation-delay:-${Math.random()*20}s;opacity:${Math.random()*0.4+0.1}`;
    document.body.appendChild(p);
}
</script>

<div class="page-wrapper">
    <div class="main-card">

        <!-- Info Panel Kiri -->
        <div class="info-panel">
            <div class="hospital-brand">
                <div class="brand-icon">🏥</div>
                <div class="brand-text">
                    <h1>RS Grin Medika</h1>
                    <span>Sistem Informasi Rumah Sakit</span>
                </div>
            </div>

            <div class="rs-info-section">
                <div class="rs-headline">
                    <div class="eyebrow">Rumah Sakit Unggulan</div>
                    <h2>Layanan <em>Kesehatan</em><br>Terbaik & Terpercaya</h2>
                    <p>Platform digital terintegrasi untuk admin, dokter, dan pasien — cepat, aman, dan mudah digunakan.</p>
                </div>

                <div class="rs-stats">
                    <div class="rs-stat">
                        <div class="num">50<span>+</span></div>
                        <div class="label">Dokter Spesialis</div>
                    </div>
                    <div class="rs-stat">
                        <div class="num">24<span>h</span></div>
                        <div class="label">Layanan IGD</div>
                    </div>
                    <div class="rs-stat">
                        <div class="num">200<span>+</span></div>
                        <div class="label">Tempat Tidur</div>
                    </div>
                </div>

                <div class="rs-features">
                    <div class="feature-row">
                        <div class="feature-icon fi-green">🩺</div>
                        <div class="feature-text">
                            <strong>Rekam Medis Digital</strong>
                            <span>Riwayat pemeriksaan tersimpan aman & terstruktur</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-icon fi-teal">📊</div>
                        <div class="feature-text">
                            <strong>Dashboard Real-time</strong>
                            <span>Pantau statistik rumah sakit secara langsung</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-icon fi-mint">🔒</div>
                        <div class="feature-text">
                            <strong>Keamanan Data Tinggi</strong>
                            <span>Data pasien dilindungi & terenkripsi penuh</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accred-badge">
                ✅ &nbsp;Terakreditasi KARS Paripurna 2025
            </div>
        </div>

        <!-- Login Panel Kanan -->
        <div class="login-panel">
            <div class="login-box">
                <div class="login-header">
                    <div class="login-avatar">🏥</div>
                    <h2>Selamat Datang</h2>
                    <p>Masuk ke sistem RS Grin Medika</p>
                </div>

                <div class="role-tabs">
                    <button class="role-tab active" onclick="setRole(this,'admin')">👔 Admin</button>
                    <button class="role-tab" onclick="setRole(this,'dokter')">🩺 Dokter</button>
                    <button class="role-tab" onclick="setRole(this,'pasien')">🧑 Pasien</button>
                </div>

                <form action="login_process.php" method="POST">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <div class="input-wrap">
                            <span class="input-icon">👤</span>
                            <input type="text" name="username" placeholder="Masukkan username Anda" value="<?= htmlspecialchars($remembered_username) ?>" required <?= $remembered_username ? '' : 'autofocus' ?>>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-wrap">
                            <span class="input-icon">🔑</span>
                            <input type="password" name="password" placeholder="Masukkan password Anda" required <?= $remembered_username ? 'autofocus' : '' ?>>
                        </div>
                    </div>
                    <div class="remember-row">
                        <label><input type="checkbox" name="remember" value="1" <?= $remembered_username ? 'checked' : '' ?>> Ingat username saya</label>
                    </div>
                    <button type="submit" class="btn-login">Masuk Sekarang →</button>
                </form>

                <div class="divider"></div>

                <div class="register-link">
                    Belum punya akun? <a href="register.php">Daftar di sini</a>
                </div>
                <div class="footer-note">© 2025 RS Grin Medika · Sistem Informasi Rumah Sakit</div>
            </div>
        </div>

    </div>
</div>

<script>
function setRole(el, role){
    document.querySelectorAll('.role-tab').forEach(t=>t.classList.remove('active'));
    el.classList.add('active');
}

// ===== Notifikasi login pakai alert bawaan browser =====
<?php if(isset($_GET['registered'])): ?>
alert("Akun berhasil dibuat! Silakan login sekarang.");
<?php endif; ?>
<?php if(isset($_GET['error'])): ?>
alert("Password yang Anda masukkan salah. Silakan coba lagi.");
<?php endif; ?>
<?php if($remembered_username && !isset($_GET['error'])): ?>
alert("Username Anda diingat lewat cookie: <?= addslashes(htmlspecialchars($remembered_username)) ?>");
<?php endif; ?>
</script>
</body>
</html>
