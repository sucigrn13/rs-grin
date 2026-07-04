<?php

session_start();

if(!isset($_SESSION['login'])){

header("Location: ../auth/login.php");

exit;

}

if($_SESSION['role']!="admin"){

die("Akses Ditolak");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Dashboard Admin</title>

</head>

<body>

<h2>Selamat Datang Admin</h2>

<h3>

<?= $_SESSION['nama']; ?>

</h3>

<a href="../auth/logout.php">

Logout

</a>

</body>

</html>