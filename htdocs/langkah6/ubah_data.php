<?php

    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "db_seminar";

    // Membuat koneksi
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

    if(mysqli_connect_errno()){
        echo "Koneksi gagal: " . mysqli_connect_error();
    }

    // Query mengubah data (ganti email Sakinah)
    $sql = "UPDATE Peserta SET email='sakinah@mail.com' WHERE nama='Sakinah'";
    $update = mysqli_query($conn, $sql);

    if(!$update){
        echo "Data Gagal diubah <br/>";
    } else {
        echo "Data Berhasil diubah <br/>";
    }

    mysqli_close($conn);
?>