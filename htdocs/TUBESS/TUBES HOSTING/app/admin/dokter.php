<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }
$data = mysqli_query($conn,"SELECT d.*, u.nama FROM dokter d JOIN users u ON d.user_id = u.id ORDER BY d.id_dokter DESC");
$pending = mysqli_query($conn, "SELECT id, nama, username, created_at FROM users WHERE role='dokter' AND id NOT IN (SELECT user_id FROM dokter) ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Dokter – RS Grin Medika</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<input type="checkbox" id="navToggle" class="nav-toggle" hidden>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-wrap">
            <div class="logo-icon">🏥</div>
            <div><h2>RS Grin Medika</h2><div class="sub">Panel Administrator</div></div>
        </div>
    </div>
    <nav>
        <div class="nav-label">Menu Utama</div>
        <a href="dashboard.php"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="antrian.php"><span class="nav-icon">🎫</span> Monitor Antrian</a>
        <a href="pasien.php"><span class="nav-icon">🧑‍⚕️</span> Data Pasien</a>
        <a href="dokter.php" class="active"><span class="nav-icon">👨‍⚕️</span> Data Dokter</a>
        <a href="user.php"><span class="nav-icon">👥</span> Data User</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Data Dokter</h1><p>Kelola informasi seluruh dokter</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Administrator</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <?php if(isset($_GET['success'])): ?>
        <script>alert("✅ " + <?= json_encode($_GET['success']) ?>);</script>
        <?php endif; ?>
        <?php if(mysqli_num_rows($pending) > 0): ?>
        <div class="card" style="border:1.5px solid #fde68a;background:linear-gradient(135deg,#fffbeb,#fef9c3);">
            <div class="card-header" style="background:transparent;border-bottom:1px solid #fde68a;">
                <h3>🆕 Pendaftaran Dokter Baru Menunggu Dilengkapi (<?= mysqli_num_rows($pending); ?>)</h3>
            </div>
            <div class="card-body">
                <p style="font-size:12.5px;color:#92400e;margin-bottom:16px;">Akun berikut sudah mendaftar sendiri lewat halaman Register dengan peran Dokter. Nama &amp; username sudah otomatis terisi — tinggal lengkapi kode dokter &amp; spesialis.</p>
                <?php while($u = mysqli_fetch_assoc($pending)): ?>
                <form action="simpan_dokter.php" method="POST" style="background:white;border-radius:12px;padding:16px 18px;margin-bottom:12px;border:1px solid #fde68a;display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
                    <input type="hidden" name="user_id" value="<?= $u['id']; ?>">
                    <div style="flex:1;min-width:160px;">
                        <div style="font-size:11px;color:#94a3b8;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Nama & Username</div>
                        <div style="font-weight:700;font-size:14px;color:#0f172a;">dr. <?= htmlspecialchars($u['nama']); ?></div>
                        <div style="font-size:12px;color:#64748b;">@<?= htmlspecialchars($u['username']); ?></div>
                    </div>
                    <div style="flex:1;min-width:150px;margin-bottom:0;">
                        <input type="text" name="kode_dokter" placeholder="Kode Dokter (mis. DR002)" required style="margin:0;">
                    </div>
                    <div style="flex:1.4;min-width:170px;margin-bottom:0;">
                        <input type="text" name="spesialis" placeholder="Spesialis" style="margin:0;">
                    </div>
                    <div style="flex:1;min-width:140px;margin-bottom:0;">
                        <input type="text" name="no_hp" placeholder="No HP" maxlength="12" pattern="[0-9]{9,12}" title="Maksimal 12 digit angka" style="margin:0;" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">✅ Lengkapi &amp; Simpan</button>
                </form>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header">
                <h3>👨‍⚕️ Daftar Dokter</h3>
                <a href="tambah_dokter.php" class="btn btn-primary">➕ Tambah Dokter Manual</a>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead>
                <tr><th>No</th><th>Kode</th><th>Nama Dokter</th><th>Spesialis</th><th>No HP</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                <?php $no=1; $has=false; while($row = mysqli_fetch_assoc($data)): $has=true; ?>
                <tr>
                    <td style="color:#94a3b8;font-size:13px;"><?= $no++; ?></td>
                    <td><span style="font-family:monospace;font-size:12px;background:#f0fdf4;color:#065f46;padding:4px 8px;border-radius:6px;font-weight:600;"><?= htmlspecialchars($row['kode_dokter']); ?></span></td>
                    <td><strong>dr. <?= htmlspecialchars($row['nama']); ?></strong></td>
                    <td><span class="badge badge-blue">🩺 <?= htmlspecialchars($row['spesialis']); ?></span></td>
                    <td style="color:#475569;"><?= htmlspecialchars($row['no_hp']); ?></td>
                    <td>
                        <a href="edit_dokter.php?id=<?= $row['id_dokter']; ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                        <a href="hapus_dokter.php?id=<?= $row['id_dokter']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data dokter ini?')">🗑️ Hapus</a>
                    </td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="6" style="text-align:center;padding:48px;color:#94a3b8;">
                    <div style="font-size:40px;margin-bottom:10px;">📭</div>
                    <div style="font-weight:600;">Belum ada data dokter</div>
                    <a href="tambah_dokter.php" class="btn btn-primary" style="margin-top:16px;">➕ Tambah Dokter Pertama</a>
                </td></tr>
                <?php endif; ?>
                </tbody>
                </table>
                </div>
            </div>
        </div>
        <a href="dashboard.php" class="btn btn-outline">← Kembali ke Dashboard</a>
    </div>
</div>
</body></html>
