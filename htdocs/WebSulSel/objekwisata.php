<?php
include "config.php";
session_start();
if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit();
}

// Cek apakah mode edit
$edit_mode = false;
$edit_row = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_result = mysqli_query($conn, "SELECT * FROM objekwisata WHERE id='$edit_id'");
    $edit_row = mysqli_fetch_assoc($edit_result);
    $edit_mode = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Objek Wisata Sulawesi Selatan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        Objek Wisata
    </header>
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
            <h1>Daftar Objek Wisata Sulawesi Selatan</h1>

            <!-- ── Alert Notifikasi ── -->
            <?php if (isset($_SESSION['alert'])): ?>
            <script>
                alert("<?= $_SESSION['alert'] ?>");
            </script>
            <?php
                unset($_SESSION['alert']);
            ?>
            <?php endif; ?>

            <?php if ($edit_mode && $edit_row): ?>
            <!-- ── Form Edit (tampil jika klik tombol Edit) ── -->
            <form id="food-form" action="objekwisata_update.php" method="post" enctype="multipart/form-data">
                <h2>Edit Objek Wisata</h2>
                <input type="hidden" name="id" value="<?= $edit_row['id'] ?>">

                <label for="nama_objek">Nama Objek Wisata:</label>
                <input type="text" id="nama_objek" name="nama_objek"
                       value="<?= htmlspecialchars($edit_row['nama_objek']) ?>" required>

                <label for="deskripsi">Deskripsi Objek Wisata:</label>
                <input type="text" id="deskripsi" name="deskripsi"
                       value="<?= htmlspecialchars($edit_row['deskripsi']) ?>" required>

                <label for="gambar">Gambar Objek Wisata:</label>
                <?php if (!empty($edit_row['gambar'])): ?>
                    <br>
                    <img src="assets/<?= htmlspecialchars($edit_row['gambar']) ?>"
                         style="width:100px; margin-bottom:8px; border-radius:4px; display:block;">
                <?php endif; ?>
                <input type="file" id="gambar" name="gambar"
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png">

                <div class="add-button">
                    <button type="submit">Simpan</button>
                    <a href="objekwisata.php"><button type="button">Batal</button></a>
                </div>
            </form>

            <?php else: ?>
            <!-- ── Form Tambah (tampil normal) ── -->
            <form id="food-form" action="objekwisata_insert.php" method="post" enctype="multipart/form-data">
                <h2>Tambah Objek Wisata</h2>

                <label for="nama_objek">Nama Objek Wisata:</label>
                <input type="text" id="nama_objek" name="nama_objek"
                       placeholder="Masukkan nama objek wisata..." required>

                <label for="deskripsi">Deskripsi Objek Wisata:</label>
                <input type="text" id="deskripsi" name="deskripsi"
                       placeholder="Masukkan deskripsi objek wisata..." required>

                <label for="gambar">Gambar Objek Wisata:</label>
                <input type="file" id="gambar" name="gambar"
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>

                <div class="add-button">
                    <button type="submit" id="submit-btn">Simpan</button>
                    <button type="reset">Batal</button>
                </div>
            </form>
            <?php endif; ?>

            <!-- ── Tabel Data ── -->
            <?php
            $result = mysqli_query($conn, "SELECT * FROM objekwisata ORDER BY id ASC");
            $no = 1;
            ?>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; margin-top:20px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Objek Wisata</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_objek']) ?></td>
                        <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                        <td>
                            <?php if (!empty($row['gambar'])): ?>
                                <img src="assets/<?= htmlspecialchars($row['gambar']) ?>"
                                     alt="<?= htmlspecialchars($row['nama_objek']) ?>"
                                     style="width:80px; height:60px; object-fit:cover; border-radius:4px;">
                            <?php else: ?>
                                <em style="color:#aaa;">Tidak ada gambar</em>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="objekwisata.php?edit=<?= $row['id'] ?>"
                               style="background:#2e7d32; color:#fff; padding:5px 14px;
                                      border-radius:4px; text-decoration:none; margin-right:6px;">
                                Edit
                            </a>
                            <a href="objekwisata_hapus.php?id=<?= $row['id'] ?>"
                               onclick="return confirm('Yakin ingin menghapus data ini?')"
                               style="background:#c0392b; color:#fff; padding:5px 14px;
                                      border-radius:4px; text-decoration:none;">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p style="margin-top:20px; color:#888;">Belum ada data objek wisata.</p>
            <?php endif; ?>

        </section>
    </div>
</body>
</html>