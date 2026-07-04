<?php
include "config.php";
session_start();
if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit();
}

// ── PROSES UPDATE (POST) ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = mysqli_real_escape_string($conn, $_POST['id']);
    $nama_objek  = mysqli_real_escape_string($conn, $_POST['nama_objek']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = basename($_FILES['gambar']['name']);
        $tmp    = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "assets/$gambar");

        $result = mysqli_query($conn,
            "UPDATE objekwisata
             SET nama_objek='$nama_objek', deskripsi='$deskripsi', gambar='$gambar'
             WHERE id='$id'"
        );
    } else {
        $result = mysqli_query($conn,
            "UPDATE objekwisata
             SET nama_objek='$nama_objek', deskripsi='$deskripsi'
             WHERE id='$id'"
        );
    }

    // ── ALERT SESSION ──
    if ($result) {
        $_SESSION['alert'] = "Data berhasil diperbarui!";
    } else {
        $_SESSION['alert'] = "Gagal memperbarui data: " . mysqli_error($conn);
    }

    header('location: objekwisata.php');
    exit();
}

// ── TAMPILKAN FORM (GET) ──────────────────────────────────────────────────────
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p style='color:red;'>ID tidak valid. <a href='objekwisata.php'>Kembali</a></p>";
    exit();
}

$id   = (int) $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM objekwisata WHERE id='$id' LIMIT 1")
);

if (!$data) {
    echo "<p style='color:red;'>Data tidak ditemukan. <a href='objekwisata.php'>Kembali</a></p>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Objek Wisata</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f6fa;
            color: #222;
            min-height: 100vh;
        }

        header {
            background: #fff;
            border-bottom: 3px solid #2e7d32;
            padding: 18px 36px;
        }
        header h1 {
            font-size: 1.35rem;
            font-weight: 700;
            color: #2e7d32;
            letter-spacing: .5px;
        }

        .card {
            max-width: 680px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 16px rgba(0,0,0,.09);
            padding: 36px 40px 32px;
        }
        .card h2 {
            font-size: 1.15rem;
            font-weight: 700;
            margin-bottom: 26px;
            color: #1b5e20;
            border-left: 4px solid #2e7d32;
            padding-left: 12px;
        }

        label {
            display: block;
            font-size: .82rem;
            font-weight: 600;
            color: #c0392b;
            margin-bottom: 6px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            border: 1px solid #d0d5dd;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: .93rem;
            color: #222;
            background: #fafafa;
            transition: border-color .2s;
            resize: vertical;
        }
        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #2e7d32;
            background: #fff;
        }

        .form-group { margin-bottom: 22px; }

        .img-preview {
            display: block;
            max-width: 200px;
            max-height: 160px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
        }
        .img-placeholder {
            width: 120px;
            height: 90px;
            background: #f0f0f0;
            border: 1px dashed #aaa;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            font-size: .78rem;
            margin-bottom: 10px;
        }

        input[type="file"] { font-size: .88rem; }
        .hint { font-size: .78rem; color: #888; margin-top: 4px; }

        .btn-row { display: flex; gap: 12px; margin-top: 10px; }
        .btn {
            padding: 10px 28px;
            border: none;
            border-radius: 6px;
            font-size: .92rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: filter .15s;
        }
        .btn:hover { filter: brightness(.9); }
        .btn-save   { background: #2e7d32; color: #fff; }
        .btn-cancel { background: #388e3c; color: #fff; }
    </style>
</head>
<body>

<header>
    <h1>Daftar Objek Wisata Sulawesi Selatan</h1>
</header>

<div class="card">
    <h2>Edit Objek Wisata</h2>

    <!-- DIPERBAIKI: action ke objekwisata_update.php (bukan objektwisata_update.php) -->
    <form method="POST" action="objekwisata_update.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">

        <div class="form-group">
            <label for="nama_objek">Nama Objek Wisata:</label>
            <input type="text" id="nama_objek" name="nama_objek"
                   value="<?= htmlspecialchars($data['nama_objek']) ?>" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Objek Wisata:</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Gambar Objek Wisata:</label>
            <?php if (!empty($data['gambar'])): ?>
                <img src="assets/<?= htmlspecialchars($data['gambar']) ?>"
                     alt="Gambar saat ini" class="img-preview">
            <?php else: ?>
                <div class="img-placeholder">Belum ada gambar</div>
            <?php endif; ?>
            <input type="file" name="gambar" accept="image/*">
            <p class="hint">Kosongkan jika tidak ingin mengganti gambar.</p>
        </div>

        <div class="btn-row">
            <button type="submit" class="btn btn-save">Simpan</button>
            <a href="objekwisata.php" class="btn btn-cancel">Batal</a>
        </div>
    </form>
</div>

</body>
</html>