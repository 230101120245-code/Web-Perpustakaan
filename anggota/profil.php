<?php
include '../koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role']!='anggota'){
    header("Location: ../index.php");
    exit;
}

$nama = $_SESSION['nama'];
$nim  = isset($_SESSION['nim']) ? $_SESSION['nim'] : '';

$folder_upload = "../upload/";
if(!file_exists($folder_upload)){
    mkdir($folder_upload,0777,true);
}

$foto_default = "../img/default.png";
$foto_profil = $foto_default;

if(isset($_SESSION['foto']) && $_SESSION['foto']!=""){
    $foto_profil = $_SESSION['foto'];
}

/* upload foto */
if(isset($_POST['upload_foto'])){
    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];

    $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
    $allowed = ['png','jpg','jpeg','webp'];

    if(in_array($ext,$allowed)){
        $nama_baru = "anggota_" . time() . "." . $ext;
        $tujuan = $folder_upload.$nama_baru;

        if(move_uploaded_file($tmp_file,$tujuan)){
            $_SESSION['foto']=$tujuan;
            header("Location: dashboard.php?page=profil");
            exit;
        }
    }
}
?>

<div class="box" style="text-align:center;">
    <h2>👤 Profil Saya</h2>

    <img src="<?= $foto_profil ?>" class="foto">

    <p><b>Nama:</b> <?= $nama ?></p>
    <p><b>NIM:</b> <?= $nim ?></p>

    <br>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="foto" required><br><br>
        <button type="submit" name="upload_foto" class="btn">
            Upload Foto
        </button>
    </form>
</div>
