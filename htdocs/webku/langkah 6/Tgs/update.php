<?php
include 'koneksi.php';

$nim = $_GET['nim'];

$data = mysqli_query($conn,
"SELECT * FROM mahasiswa WHERE nim='$nim'");

$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama  = $_POST['nama'];
    $email = $_POST['email'];

    mysqli_query($conn,
    "UPDATE mahasiswa
     SET nama='$nama',
         email='$email'
     WHERE nim='$nim'");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="POST">

    NIM <br>
    <input type="text"
           value="<?php echo $d['nim']; ?>"
           readonly><br><br>

    Nama <br>
    <input type="text"
           name="nama"
           value="<?php echo $d['nama']; ?>"
           required><br><br>

    Email <br>
    <input type="email"
           name="email"
           value="<?php echo $d['email']; ?>"
           required><br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>

<br>
<a href="index.php">Kembali</a>

</body>
</html>