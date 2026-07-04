<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nim   = $_POST['nim'];
    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    mysqli_query($conn,
    "INSERT INTO mahasiswa(nim,nama,email)
    VALUES('$nim','$nama','$email')");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<form method="POST">

    NIM <br>
    <input type="text" name="nim" required><br><br>

    Nama <br>
    <input type="text" name="nama" required><br><br>

    Email <br>
    <input type="email" name="email" required><br><br>

    <button type="submit" name="simpan">
        Simpan
    </button>

</form>

<br>
<a href="index.php">Kembali</a>

</body>
</html>