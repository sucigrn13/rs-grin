<?php
session_start();
if(isset($_SESSION['login'])){ header("Location: ../index/index.php"); exit; }

$error = '';
if(isset($_GET['error'])){
    switch($_GET['error']){
        case 'kosong':   $error = 'Semua field wajib diisi.'; break;
        case 'username': $error = 'Username sudah dipakai, pilih username lain.'; break;
        case 'role':     $error = 'Pilih peran yang valid.'; break;
        case 'gagal':    $error = 'Pendaftaran gagal, coba lagi.'; break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }

:root{
    --emerald:#059669; --emerald-dark:#047857; --emerald-light:#10b981;
}

body {
    font-family:'Plus Jakarta Sans',sans-serif;
    min-height:100vh;
    display:flex; align-items:center; justify-content:center;
    position:relative; overflow:hidden;
}

/* Hospital background — estetik & simetris, senada tema hijau */
.bg-photo {
    position:fixed; inset:0; z-index:0;
    background:url('https://images.unsplash.com/photo-1653455859412-86f62a0e0c4b?w=1920&q=85&fit=crop&auto=format') center/cover no-repeat;
}
.bg-photo::after {
    content:''; position:absolute; inset:0;
    background:linear-gradient(150deg, rgba(6,95,70,0.72) 0%, rgba(4,120,87,0.76) 45%, rgba(3,20,20,0.90) 100%);
}
.bg-grid {
    position:fixed; inset:0; z-index:1;
    background-image: linear-gradient(rgba(5,150,105,0.05) 1px, transparent 1px),
                      linear-gradient(90deg, rgba(5,150,105,0.05) 1px, transparent 1px);
    background-size: 50px 50px;
}

.register-card {
    position:relative; z-index:10;
    background:rgba(255,255,255,0.98);
    width:100%; max-width:480px;
    border-radius:24px;
    padding:44px 40px;
    box-shadow: 0 40px 100px rgba(0,0,0,0.6), 0 0 0 1px rgba(255,255,255,0.08);
    margin: 20px;
}

.card-head { text-align:center; margin-bottom:32px; }
.card-head .icon {
    width:68px; height:68px;
    background:linear-gradient(135deg, var(--emerald-dark), var(--emerald-light));
    border-radius:20px;
    display:flex; align-items:center; justify-content:center;
    font-size:30px; margin:0 auto 16px;
    box-shadow:0 10px 30px rgba(5,150,105,0.35);
}
.card-head h2 { font-size:23px; font-weight:800; color:#0f172a; letter-spacing:-0.3px; }
.card-head p { font-size:13px; color:#64748b; margin-top:5px; }

.error-box {
    background:#fef2f2; color:#b91c1c;
    padding:12px 16px; border-radius:12px;
    font-size:13px; margin-bottom:20px;
    border-left:4px solid #ef4444;
    display:flex; align-items:center; gap:8px;
}
.success-box {
    background:#f0fdf4; color:#15803d;
    padding:12px 16px; border-radius:12px;
    font-size:13px; margin-bottom:20px;
    border-left:4px solid #16a34a;
    display:flex; align-items:center; gap:8px;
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

.form-group { margin-bottom:16px; }
.form-label { display:block; font-size:11px; font-weight:700; color:#475569; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.6px; }
.input-wrap { position:relative; }
.input-icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:16px; color:#94a3b8; pointer-events:none; }
.input-wrap input, .input-wrap select {
    width:100%; padding:13px 14px 13px 44px;
    border:1.5px solid #e2e8f0; border-radius:12px;
    font-size:14px; font-family:'Plus Jakarta Sans',sans-serif;
    color:#0f172a; transition:all 0.2s; background:white;
}
.input-wrap input:focus, .input-wrap select:focus {
    outline:none; border-color:var(--emerald);
    box-shadow:0 0 0 4px rgba(5,150,105,0.1);
}
.input-wrap select { cursor:pointer; }

.btn-reg {
    width:100%; padding:15px;
    background:linear-gradient(135deg, var(--emerald-dark), var(--emerald-light));
    color:white; border:none; border-radius:12px;
    font-size:15px; font-weight:700; cursor:pointer;
    margin-top:8px; transition:all 0.2s;
    font-family:'Plus Jakarta Sans',sans-serif;
    letter-spacing:0.3px;
}
.btn-reg:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(5,150,105,0.4); }
.btn-reg:active { transform:translateY(0); }

.divider { height:1px; background:linear-gradient(90deg,transparent,#e2e8f0,transparent); margin:24px 0; }
.login-link { text-align:center; font-size:14px; color:#64748b; }
.login-link a { color:var(--emerald-dark); font-weight:700; text-decoration:none; }
.login-link a:hover { text-decoration:underline; }

.info-note {
    background:#f0fdf4; border:1px solid #bbf7d0;
    border-radius:10px; padding:11px 14px;
    font-size:12px; color:#15803d; margin-top:16px;
    line-height:1.6;
}
</style>
</head>
<body>
<div class="bg-photo"></div>
<div class="bg-grid"></div>

<div class="register-card">
    <div class="card-head">
        <div class="icon">📋</div>
        <h2>Buat Akun Baru</h2>
        <p>Daftarkan diri ke sistem RS Grin Medika</p>
    </div>

    <form action="register_process.php" method="POST">
        <div class="form-group">
            <label class="form-label">Nama Lengkap <span style="color:#ef4444">*</span></label>
            <div class="input-wrap">
                <span class="input-icon">👤</span>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap Anda"
                       value="<?= isset($_GET['error']) ? htmlspecialchars($_POST['nama'] ?? '') : '' ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Username <span style="color:#ef4444">*</span></label>
            <div class="input-wrap">
                <span class="input-icon">🔤</span>
                <input type="text" name="username" placeholder="Pilih username unik (tanpa spasi)" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Password <span style="color:#ef4444">*</span></label>
            <div class="input-wrap">
                <span class="input-icon">🔑</span>
                <input type="password" name="password" placeholder="Buat password yang aman (min. 6 karakter)" minlength="6" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Peran / Role <span style="color:#ef4444">*</span></label>
            <div class="input-wrap">
                <span class="input-icon">🏷️</span>
                <select name="role" required>
                    <option value="">— Pilih Peran —</option>
                    <option value="admin">👔 Admin</option>
                    <option value="dokter">🩺 Dokter</option>
                    <option value="pasien">🧑 Pasien</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-reg">✅ Daftar Sekarang</button>
    </form>

    <div class="info-note">
        💡 Setelah mendaftar, Anda langsung bisa login dengan username dan password yang dibuat di sini.
    </div>

    <div class="divider"></div>
    <div class="login-link">Sudah punya akun? <a href="login.php">Masuk di sini</a></div>
</div>

<script>
<?php if($error): ?>
alert("<?= addslashes($error) ?>");
<?php endif; ?>
</script>
</body>
</html>
