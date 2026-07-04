<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form action="tambah.php" method="POST">
    <table>
        <tr>
            <td>NIM</td>
            <td><input type="text" name="nim" required></td>
        </tr>

        <tr>
            <td>Nama</td>
            <td><input type="text" name="nama" required></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><input type="email" name="email" required></td>
        </tr>

        <tr>
            <td></td>
            <td>
                <button type="submit">Simpan</button>
            </td>
        </tr>
    </table>
</form>

</body>
</html>