<?php

session_start();
include "../config/database.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if($username === '' || $password === ''){
    header("Location: login.php?error=1");
    exit;
}

$username_safe = mysqli_real_escape_string($conn, $username);
$result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username_safe'");

if($result && mysqli_num_rows($result) > 0){

    $user = mysqli_fetch_assoc($result);

    if(password_verify($password, $user['password'])){

        // ===== Cookie: baca waktu login terakhir SEBELUM ditimpa =====
        $_SESSION['previous_login'] = $_COOKIE['last_login_' . $user['role']] ?? null;

        $_SESSION['login']    = true;
        $_SESSION['id']       = $user['id'];
        $_SESSION['nama']     = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];

        // ===== Cookie: catat waktu login terakhir per role (30 hari) =====
        setcookie('last_login_' . $user['role'], date('d M Y H:i'), time() + (30 * 24 * 60 * 60), "/");

        // ===== Cookie: "Ingat Saya" untuk mengingat username =====
        if($remember){
            setcookie('remembered_username', $user['username'], time() + (30 * 24 * 60 * 60), "/");
        } else {
            setcookie('remembered_username', '', time() - 3600, "/");
        }

        if($user['role'] == "admin"){
            header("Location: ../admin/dashboard.php");
        } elseif($user['role'] == "dokter"){
            header("Location: ../dokter/dashboard.php");
        } else {
            header("Location: ../pasien/dashboard.php");
        }
        exit;

    } else {
        header("Location: login.php?error=1");
        exit;
    }

} else {
    header("Location: login.php?error=1");
    exit;
}
