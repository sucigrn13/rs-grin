<?php
session_start();
include "../config/database.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: register.php");
    exit;
}

$nama     = trim(mysqli_real_escape_string($conn, $_POST['nama']));
$username = trim(mysqli_real_escape_string($conn, $_POST['username']));
$password = $_POST['password'];
$role     = $_POST['role'];

// Validasi tidak boleh kosong
if(!$nama || !$username || !$password || !$role){
    header("Location: register.php?error=kosong");
    exit;
}

// Validasi role
$allowed_roles = ['admin','dokter','pasien'];
if(!in_array($role, $allowed_roles)){
    header("Location: register.php?error=role");
    exit;
}

// Cek username sudah dipakai
$cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
if(mysqli_num_rows($cek) > 0){
    header("Location: register.php?error=username");
    exit;
}

// Hash password dengan password_hash (kompatibel dengan password_verify di login)
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke database
$query = mysqli_query($conn,
    "INSERT INTO users (nama, username, password, role)
     VALUES ('$nama', '$username', '$hashed', '$role')"
);

if($query){
    header("Location: login.php?registered=1");
    exit;
} else {
    header("Location: register.php?error=gagal");
    exit;
}
?>
