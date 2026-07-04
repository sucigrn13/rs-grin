<?php
include 'koneksi.php';

mysqli_query($conn,
"DELETE FROM mahasiswa
WHERE nim='".$_GET['nim']."'");

header("location:index.php");
?>