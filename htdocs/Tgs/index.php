<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="create.php">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");

while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?php echo $d['nim']; ?></td>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['email']; ?></td>
    <td>
        <a href="edit.php?nim=<?php echo $d['nim']; ?>">Edit</a>
        <a href="hapus.php?nim=<?php echo $d['nim']; ?>">Hapus</a>
    </td>
</tr> 
<?php } ?>

</table>

</body>
</html>