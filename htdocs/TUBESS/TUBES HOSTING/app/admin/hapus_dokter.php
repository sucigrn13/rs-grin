<?php

session_start();
include "../config/database.php";

if(!isset($_SESSION['login']) || $_SESSION['role'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

if($id > 0){
    $res = mysqli_query($conn, "SELECT user_id FROM dokter WHERE id_dokter = $id");
    $row = $res ? mysqli_fetch_assoc($res) : null;

    if($row){
        $user_id = intval($row['user_id']);
        mysqli_query($conn, "DELETE FROM dokter WHERE id_dokter = $id");
        mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");
    }
}

header("Location: dokter.php?success=Data+dokter+berhasil+dihapus");
exit;
