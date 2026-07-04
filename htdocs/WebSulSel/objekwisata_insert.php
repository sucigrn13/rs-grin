<?php
include "config.php";

$foto = $_FILES['foto']['name'];

$lokasi = $_FILES['foto']['tmp_name'];
$tipefile = $_FILES['foto']['type'];
$ukuranfile = $_FILES['foto']['size'];

$error = "";

if($foto == ""){

    $query = mysqli_query($conn, "
        INSERT INTO objekwisata SET
        nama_objek = '$_POST[nama_objek]',
        deskripsi = '$_POST[deskripsi]'
    ");

} else {

    if(
        $tipefile != "image/jpeg" &&
        $tipefile != "image/jpg" &&
        $tipefile != "image/png"
    ){

        $error = "Tipe file tidak didukung";

    } elseif($ukuranfile >= 1000000){

        $error = "Ukuran file lebih dari 1 MB";

    } else {

        $ext = strrchr($foto, ".");

        $foto = basename($foto, $ext) . time() . $ext;

        move_uploaded_file(
            $lokasi,
            "assets/" . $foto
        );

        $query = mysqli_query($conn, "
            INSERT INTO objekwisata SET
            gambar = '$foto',
            nama_objek = '$_POST[nama_objek]',
            deskripsi = '$_POST[deskripsi]'
        ");
    }
}

if($error != ""){

    echo "<script>alert('$error')</script>";
    echo "<meta http-equiv='refresh' content='0; url=objekwisata.php'>";

} elseif($query){

    echo "<script>alert('Data berhasil disimpan')</script>";
    echo "<meta http-equiv='refresh' content='0; url=objekwisata.php'>";

} else {

    echo "<script>alert('Tidak dapat menyimpan data')</script>";
    echo mysqli_error($conn);
}
?>