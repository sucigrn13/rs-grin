<?php
session_start();
include "../config/database.php";
if(!isset($_SESSION['login'])){ header("Location: ../auth/login.php"); exit; }
if($_SESSION['role'] != "dokter"){ die("Akses ditolak"); }

$dokterRes = mysqli_query($conn, "SELECT id_dokter FROM dokter WHERE user_id = " . intval($_SESSION['id']));
$dokterRow = $dokterRes ? mysqli_fetch_assoc($dokterRes) : null;
$id_dokter = $dokterRow ? intval($dokterRow['id_dokter']) : 0;

$id = intval($_GET['id'] ?? 0);
if($id > 0 && $id_dokter > 0){
    // Hanya boleh hapus surat milik dokter yang bersangkutan
    mysqli_query($conn, "DELETE FROM surat WHERE id_surat = $id AND dokter_id = $id_dokter");
}

header("Location: surat.php?success=Surat+berhasil+dihapus");
exit;
