<?php

$host = "sql202.infinityfree.com";
$user = "if0_42337722";
$pass = "lfyLtFRjA7UHlv";
$db   = "if0_42337722_db_rs";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>