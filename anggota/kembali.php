<?php
include '../koneksi.php';

if(isset($_POST['kembalikan'])){
    $nim = $_SESSION['nim'];
    $nama = $_SESSION['nama'];
    $judul = $_POST['judul'];
    $tanggal = date('Y-m-d');

    mysqli_query($conn,"INSERT INTO pengembalian 
    VALUES('','$nim','$nama','$judul','$tanggal')");

    header("Location: dashboard.php?page=kembali");
}
?>
