<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if($id > 0){
    $stmt = $conn->prepare("DELETE FROM pasien WHERE id_pasien = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: pasien.php?success=Data+pasien+berhasil+dihapus");
exit;
