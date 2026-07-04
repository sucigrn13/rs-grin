<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nim   = $_POST['nim'];
    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    $cek = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");

    if (mysqli_num_rows($cek) > 0) {
        echo "NIM sudah terdaftar!";
        exit;
    }

    $query = "INSERT INTO mahasiswa (nim, nama, email)
              VALUES ('$nim', '$nama', '$email')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }

} else {
    header("Location: create.php");
    exit;
}
?>