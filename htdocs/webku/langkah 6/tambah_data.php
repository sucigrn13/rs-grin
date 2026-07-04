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

    // Data yang akan dimasukkan
    $nama  = "Sakinah";
    $noHP  = "081234567891";
    $email = "sakinah@contoh.com";

    // Query menambah data
    $sql = "INSERT INTO Peserta (nama, noHP, email)
            VALUES ('$nama', '$noHP', '$email')";

    if(mysqli_query($conn, $sql)){
        echo "Data berhasil ditambahkan <br/>";
        echo "Nama : $nama <br/>";
        echo "No HP : $noHP <br/>";
        echo "Email : $email <br/>";
    } else {
        echo "Gagal menambah data: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
?>