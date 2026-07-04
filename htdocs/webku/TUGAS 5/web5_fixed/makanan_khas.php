<?php
ini_set('session.save_path', __DIR__ . '/sessions');
if (!is_dir(__DIR__ . '/sessions')) mkdir(__DIR__ . '/sessions', 0777, true);
session_start();
if (!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }
$username = $_SESSION['username'];

if (!isset($_SESSION['makanan'])) {
    $_SESSION['makanan'] = [
        ['id'=>1,'nama'=>'Coto Makassar','gambar'=>'coto-makassar.jpg','deskripsi'=>'Hidangan sup tradisional khas Makassar, terbuat dari daging sapi dan rempah khas.'],
        ['id'=>2,'nama'=>'Pallubasa',    'gambar'=>'Pallubasa.jpg',    'deskripsi'=>'Makanan khas Makassar, mirip dengan Coto Makassar namun dengan tambahan kelapa parut.'],
        ['id'=>3,'nama'=>'Pisang Ijo',   'gambar'=>'pisang-ijo.jpg',   'deskripsi'=>'Hidangan penutup berbahan dasar pisang yang dibalut dengan adonan tepung berwarna hijau.'],
    ];
}

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['aksi']??'')==='tambah') {
    $nama=trim($_POST['nama']); $deskripsi=trim($_POST['deskripsi']); $gambar='';
    if (!empty($_FILES['gambar']['name'])) {
        $ext=pathinfo($_FILES['gambar']['name'],PATHINFO_EXTENSION);
        $gambar='uploads/'.time().'.'.$ext;
        if (!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads',0777,true);
        move_uploaded_file($_FILES['gambar']['tmp_name'],__DIR__.'/'.$gambar);
    }
    $newId=count($_SESSION['makanan'])>0?max(array_column($_SESSION['makanan'],'id'))+1:1;
    $_SESSION['makanan'][]=['id'=>$newId,'nama'=>$nama,'gambar'=>$gambar,'deskripsi'=>$deskripsi];
    header("Location: makanan_khas.php?pesan=tambah"); exit();
}

if (isset($_GET['hapus'])) {
    $hid=(int)$_GET['hapus'];
    $_SESSION['makanan']=array_values(array_filter($_SESSION['makanan'],fn($m)=>$m['id']!==$hid));
    header("Location: makanan_khas.php?pesan=hapus"); exit();
}

if ($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['aksi']??'')==='edit') {
    $eid=$_POST['edit_id']; $nama=trim($_POST['nama']); $desk=trim($_POST['deskripsi']);
    foreach($_SESSION['makanan'] as &$m) {
        if($m['id']==(int)$eid){
            $m['nama']=$nama; $m['deskripsi']=$desk;
            if(!empty($_FILES['gambar']['name'])){
                $ext=pathinfo($_FILES['gambar']['name'],PATHINFO_EXTENSION);
                $m['gambar']='uploads/'.time().'.'.$ext;
                if(!is_dir(__DIR__.'/uploads')) mkdir(__DIR__.'/uploads',0777,true);
                move_uploaded_file($_FILES['gambar']['tmp_name'],__DIR__.'/'.$m['gambar']);
            }
            break;
        }
    } unset($m);
    header("Location: makanan_khas.php?pesan=edit"); exit();
}

$editData=null;
if(isset($_GET['edit'])){
    $eid=(int)$_GET['edit'];
    foreach($_SESSION['makanan'] as $m) if($m['id']===$eid){$editData=$m;break;}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makanan Khas - Kuliner Sulawesi Selatan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <span class="topbar-title">Kuliner Sulawesi Selatan</span>
    <span class="topbar-greeting">Hi, <?= htmlspecialchars($username) ?> 👋</span>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="dashboard.php">Dashboard</a>
    <a href="makanan_khas.php" class="active">Makanan Khas</a>
    <a href="logout.php">Keluar</a>
</div>

<!-- KONTEN -->
<div class="page-wrap">

    <h2>Daftar Makanan Khas Sulawesi Selatan</h2>

    <?php if(isset($_GET['pesan'])): ?>
    <script>
    window.addEventListener('DOMContentLoaded', function() {
        <?php if($_GET['pesan']==='tambah'): ?>
            alert('Data makanan berhasil ditambahkan.');
        <?php elseif($_GET['pesan']==='hapus'): ?>
            alert('Data makanan berhasil dihapus.');
        <?php elseif($_GET['pesan']==='edit'): ?>
            alert('Data makanan berhasil diperbarui.');
        <?php endif; ?>
    });
    </script>
    <?php endif; ?>

    <!-- FORM -->
    <div class="form-card">
        <?php if($editData): ?>
            <h3>✏️ Edit Makanan Khas</h3>
            <form method="POST" action="makanan_khas.php" enctype="multipart/form-data"
                  onsubmit="return validasiForm(this)">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="edit_id" value="<?= $editData['id'] ?>">
                <label>Nama Makanan:</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($editData['nama']) ?>">
                <label>Deskripsi Makanan:</label>
                <input type="text" name="deskripsi" value="<?= htmlspecialchars($editData['deskripsi']) ?>">
                <label>Gambar (kosongkan jika tidak diganti):</label>
                <input type="file" name="gambar" accept="image/*">
                <button type="submit" class="btn-tambah">Simpan Perubahan</button>
                <a href="makanan_khas.php" class="btn-batal">Batal</a>
            </form>
        <?php else: ?>
            <h3>➕ Tambah Makanan Khas</h3>
            <form method="POST" action="makanan_khas.php" enctype="multipart/form-data"
                  onsubmit="return validasiForm(this)">
                <input type="hidden" name="aksi" value="tambah">
                <label>Nama Makanan:</label>
                <input type="text" name="nama" placeholder="Masukkan nama makanan...">
                <label>Deskripsi Makanan:</label>
                <input type="text" name="deskripsi" placeholder="Masukkan deskripsi makanan...">
                <label>Gambar Makanan:</label>
                <input type="file" name="gambar" accept="image/*">
                <button type="submit" class="btn-tambah">Tambah</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- TABEL -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>No</th><th>Nama Makanan</th><th>Gambar</th><th>Deskripsi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php if(empty($_SESSION['makanan'])): ?>
                    <tr><td colspan="5" style="text-align:center;color:#888;padding:30px;">Belum ada data.</td></tr>
                <?php else: $no=1; foreach($_SESSION['makanan'] as $m): ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($m['nama']) ?></td>
                    <td style="text-align:center;">
                        <img src="<?= htmlspecialchars($m['gambar']) ?>"
                             alt="<?= htmlspecialchars($m['nama']) ?>"
                             onerror="this.src='https://placehold.co/75x75/333/white?text=No+Img'">
                    </td>
                    <td><?= htmlspecialchars($m['deskripsi']) ?></td>
                    <td>
                        <div class="aksi-wrap">
                            <a href="makanan_khas.php?edit=<?= $m['id'] ?>" class="btn-edit">Edit</a>
                            <button class="btn-hapus"
                                onclick="bukaKonfirm('makanan_khas.php?hapus=<?= $m['id'] ?>', '<?= htmlspecialchars($m['nama'],ENT_QUOTES) ?>')">
                                Hapus
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

</div><!-- /.page-wrap -->

<!-- FOOTER: fixed bottom, full width, kiri ke kanan -->
<div class="page-footer">
    &copy; 2026 Kuliner Sulawesi Selatan
</div>

<!-- MODAL DETAIL -->
<div class="modal-overlay" id="modalOverlay" onclick="tutupModalLuar(event)">
    <div class="modal-box">
        <button class="modal-close" onclick="tutupModal()">&times;</button>
        <img id="modalGambar" src="" alt="">
        <h3 id="modalNama"></h3>
        <p  id="modalDeskripsi"></p>
    </div>
</div>

<script>
/* ---- VALIDASI FORM ---- */
function validasiForm(form) {
    var nama = form.querySelector('input[name="nama"]');
    var desk = form.querySelector('input[name="deskripsi"]');
    var errors = [];
    if (!nama.value.trim()) errors.push('Nama makanan wajib diisi.');
    if (!desk.value.trim()) errors.push('Deskripsi makanan wajib diisi.');
    if (errors.length > 0) {
        alert(errors.join('\n'));
        return false;
    }
    return true;
}

/* ---- KONFIRMASI HAPUS ---- */
function bukaKonfirm(url, nama) {
    if (confirm('Yakin ingin menghapus ' + nama + '?\nData tidak dapat dikembalikan.')) {
        window.location.href = url;
    }
}

document.addEventListener('keydown', function(e){
    if(e.key==='Escape'){ tutupModal(); }
});

/* ---- MODAL DETAIL ---- */
function bukaModal(gambar, nama, deskripsi) {
    document.getElementById('modalGambar').src = gambar || 'https://placehold.co/400x200/333/white?text=No+Image';
    document.getElementById('modalNama').textContent = nama;
    document.getElementById('modalDeskripsi').textContent = deskripsi;
    document.getElementById('modalOverlay').classList.add('aktif');
}
function tutupModal() { document.getElementById('modalOverlay').classList.remove('aktif'); }
function tutupModalLuar(e) { if(e.target===document.getElementById('modalOverlay')) tutupModal(); }
</script>

</body>
</html>
