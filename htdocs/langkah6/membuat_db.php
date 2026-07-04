<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";

$conn = mysqli_connect($dbhost, $dbuser, $dbpass);

if(mysqli_connect_errno()){
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "CREATE DATABASE IF NOT EXISTS db_seminar";

if(mysqli_query($conn, $sql)){
    echo "Database berhasil dibuat";
} else {
    echo "Gagal: " . mysqli_error($conn);
} 

mysqli_close($conn);
?>