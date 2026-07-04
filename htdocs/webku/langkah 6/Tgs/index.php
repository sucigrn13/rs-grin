<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="create.php">
    <button>Tambah Data</button>
</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

<?php
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");

while($d = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?php echo $d['nim']; ?></td>
    <td><?php echo $d['nama']; ?></td>
    <td><?php echo $d['email']; ?></td>
    <td>
        <a href="update.php?nim=<?php echo $d['nim']; ?>">Edit</a> |
        <a href="delete.php?nim=<?php echo $d['nim']; ?>"
           onclick="return confirm('Yakin ingin menghapus data ini?')">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>