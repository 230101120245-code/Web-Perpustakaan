<?php
include '../koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role']!='anggota'){
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['submit_rating'])){
    $nim        = $_SESSION['nim'];
    $nama       = $_SESSION['nama'];
    $judul_buku = $_POST['judul_buku'];
    $rating     = $_POST['rating'];

    mysqli_query($conn,"
        INSERT INTO rating (nim,nama,judul_buku,rating)
        VALUES ('$nim','$nama','$judul_buku','$rating')
    ");

    header("Location: dashboard.php?page=dashboard");
    exit;
}
?>
