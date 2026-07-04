<?php

include "config.php";

$id = $_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM objekwisata WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if($row['gambar'] != ""){
    @unlink("assets/".$row['gambar']);
}

mysqli_query(
    $conn,
    "DELETE FROM objekwisata WHERE id='$id'"
);

header("Location: objekwisata.php");
exit;
?>