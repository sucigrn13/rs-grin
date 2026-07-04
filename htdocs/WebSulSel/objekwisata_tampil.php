<?php
include "config.php";

$query = mysqli_query($conn, "SELECT * FROM objekwisata ORDER BY id DESC");
$no = 0;
?>
<table id="food-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Objek Wisata</th>
            <th>Gambar</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($data = mysqli_fetch_array($query)) {
            $no++;
        ?>
        <tr>
            <td><?= $no ?></td>
            <td><?= htmlspecialchars($data['nama_objek']) ?></td>
            <td>
                <?php if (!empty($data['gambar'])): ?>
                    <img src="assets/<?= htmlspecialchars($data['gambar']) ?>" width="100">
                <?php else: ?>
                    <em style="color:#aaa;">-</em>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($data['deskripsi']) ?></td>
            <td>
                <a class="tombol edit"
                   href="objekwisata_update.php?id=<?= $data['id'] ?>">Edit</a>
                <a class="tombol hapus"
                   onclick="return confirm('Yakin ingin menghapus?')"
                   href="objekwisata_hapus.php?id=<?= $data['id'] ?>&gambar=<?= urlencode($data['gambar']) ?>">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>