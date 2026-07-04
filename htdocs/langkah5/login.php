<?php
session_start();

$username = $_POST['username'];
$password = md5($_POST['password']);

if ($username == "admin" && $password == md5("admin123")) {
    $_SESSION['user'] = $username;
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: index.php?error=1");
    exit;
}
?>
