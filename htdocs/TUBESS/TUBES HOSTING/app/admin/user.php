<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "admin"){ die("Akses ditolak"); }

// Filter opsional berdasarkan role lewat query string ?role=admin/dokter/pasien
$filter = $_GET['role'] ?? '';
$allowed = ['admin','dokter','pasien'];
$where = '';
if(in_array($filter, $allowed)){
    $filter_safe = mysqli_real_escape_string($conn, $filter);
    $where = "WHERE role = '$filter_safe'";
}

$data = mysqli_query($conn, "SELECT id, nama, username, role, created_at FROM users $where ORDER BY id DESC");
$totalUsers = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$totalUsers = mysqli_fetch_assoc($totalUsers)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data User – RS Grin Medika</title>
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
        <a href="dokter.php"><span class="nav-icon">👨‍⚕️</span> Data Dokter</a>
        <a href="user.php" class="active"><span class="nav-icon">👥</span> Data User</a>
        <a href="surat.php"><span class="nav-icon">📄</span> Surat Pasien</a>
        <a href="video.php"><span class="nav-icon">🎥</span> Video Edukasi</a>
    </nav>
    <div class="sidebar-footer"><a href="../auth/logout.php">🚪 Keluar</a></div>
</div>
<label for="navToggle" class="sidebar-overlay"></label>
<div class="content">
    <div class="topbar"><label for="navToggle" class="topbar-burger">☰</label><div class="topbar-left"><h1>Data User</h1><p>Daftar seluruh akun pengguna terdaftar di sistem</p></div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)); ?></div>
                <div><div style="font-weight:700;font-size:13px;"><?= $_SESSION['nama']; ?></div><div style="font-size:11px;color:#64748b;">Administrator</div></div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="card">
            <div class="card-header">
                <h3>👥 Seluruh User (<?= $totalUsers; ?>)</h3>
                <div style="display:flex;gap:8px;">
                    <a href="user.php" class="btn btn-sm <?= $filter==='' ? 'btn-primary' : 'btn-outline' ?>">Semua</a>
                    <a href="user.php?role=admin" class="btn btn-sm <?= $filter==='admin' ? 'btn-primary' : 'btn-outline' ?>">Admin</a>
                    <a href="user.php?role=dokter" class="btn btn-sm <?= $filter==='dokter' ? 'btn-primary' : 'btn-outline' ?>">Dokter</a>
                    <a href="user.php?role=pasien" class="btn btn-sm <?= $filter==='pasien' ? 'btn-primary' : 'btn-outline' ?>">Pasien</a>
                </div>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-wrap">
                <table>
                <thead>
                <tr><th>No</th><th>Nama</th><th>Username</th><th>Role</th><th>Terdaftar Sejak</th></tr>
                </thead>
                <tbody>
                <?php $no=1; $has=false; while($row = mysqli_fetch_assoc($data)): $has=true;
                    $badgeClass = $row['role']==='admin' ? 'badge-purple' : ($row['role']==='dokter' ? 'badge-green' : 'badge-yellow');
                ?>
                <tr>
                    <td style="color:#94a3b8;font-size:13px;"><?= $no++; ?></td>
                    <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                    <td style="color:#475569;">@<?= htmlspecialchars($row['username']); ?></td>
                    <td><span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars(ucfirst($row['role'])); ?></span></td>
                    <td style="color:#64748b;font-size:13px;"><?= isset($row['created_at']) ? htmlspecialchars(date('d M Y H:i', strtotime($row['created_at']))) : '-'; ?></td>
                </tr>
                <?php endwhile; if(!$has): ?>
                <tr><td colspan="5" style="text-align:center;padding:48px;color:#94a3b8;">
                    <div style="font-size:40px;margin-bottom:10px;">📭</div>
                    <div style="font-weight:600;">Belum ada data user</div>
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
</body>
</html>
