<?php

    $dbhost = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "db_seminar";

    // Membuat koneksi (sekarang sudah pakai nama database)
    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

    if(mysqli_connect_errno()){
        echo "Koneksi gagal: " . mysqli_connect_error();
    }

    // Query membuat tabel
    $sql = "CREATE TABLE Peserta (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(30) NOT NULL,
        noHP VARCHAR(13) NOT NULL,
        email VARCHAR(50)
    )";

    if(mysqli_query($conn, $sql)){
        echo "Table Peserta berhasil dibuat";
    } else {
        echo "Gagal membuat tabel: " . mysqli_error($conn);
    }

    mysqli_close($conn);
?>