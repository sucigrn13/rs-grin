<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "pasien"){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = intval($_SESSION['id']);
$id_antrian = intval($_GET['id'] ?? 0);

$pasienRes = mysqli_query($conn, "SELECT id_pasien FROM pasien WHERE user_id = $user_id");
$pasien = $pasienRes ? mysqli_fetch_assoc($pasienRes) : null;

if($pasien && $id_antrian > 0){
    $id_pasien = intval($pasien['id_pasien']);
    // Hanya boleh membatalkan antrian miliknya sendiri, dan hanya jika masih menunggu
    mysqli_query($conn, "UPDATE antrian SET status = 'batal'
        WHERE id_antrian = $id_antrian AND pasien_id = $id_pasien AND status = 'menunggu'");
}

header("Location: antrian.php?success=Antrian+dibatalkan");
exit;
