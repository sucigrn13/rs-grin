<?php

    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";

    // Membuat koneksi (tanpa nama database dulu)
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass);

    if(mysqli_connect_errno()){
        echo "Koneksi gagal: " . mysqli_connect_error();
    }

    // Query membuat database
    $sql = "CREATE DATABASE db_seminar";

    if(mysqli_query($conn, $sql)){
        echo "Database berhasil dibuat";
    } else {
        echo "Gagal membuat database: " . mysqli_error($conn);
    }

    mysqli_close($conn);
?>