<?php
include "config.php";
session_start();
if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit();
}

// Ambil data berdasarkan id dari URL
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM objekwisata WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Objek Wisata</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>Objek Wisata</header>
<div class="container">
    <aside class="sidebar">
        <nav>
            <ul>
                <li><a href="menuutama.php">Dashboard</a></li>
                <li><a href="tabel-makanan.php">Makanan Khas</a></li>
                <li><a href="objekwisata.php">Objek Wisata</a></li>
                <li><a href="logout.php">Keluar</a></li>
            </ul>
        </nav>
    </aside>
    <section class="content">
        <h1>Edit Objek Wisata</h1>
        <form action="objekwisata_update.php" method="post" enctype="multipart/form-data">
            
            <!-- id disimpan di hidden input, dikirim saat submit -->
            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <label for="nama_objek">Nama Objek Wisata:</label>
            <input type="text" id="nama_objek" name="nama_objek"
                   value="<?= htmlspecialchars($row['nama_objek']) ?>" required>

            <label for="deskripsi">Deskripsi Objek Wisata:</label>
            <input type="text" id="deskripsi" name="deskripsi"
                   value="<?= htmlspecialchars($row['deskripsi']) ?>" required>

            <label for="gambar">Gambar (kosongkan jika tidak diganti):</label>
            <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png">

            <?php if (!empty($row['gambar'])): ?>
                <br>
                <img src="assets/<?= htmlspecialchars($row['gambar']) ?>"
                     style="width:100px; margin-top:8px; border-radius:4px;">
            <?php endif; ?>

            <div class="add-button">
                <button type="submit">Update</button>
                <a href="objekwisata.php"><button type="button">Batal</button></a>
            </div>
        </form>
    </section>
</div>
</body>
</html>