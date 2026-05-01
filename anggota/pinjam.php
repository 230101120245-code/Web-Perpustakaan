<?php
session_start();
include '../koneksi.php';

/* =========================
   PROSES PINJAM BUKU
========================= */
if(isset($_POST['pinjam'])){

    // Ambil data dari session (aman)
    $nim    = $_SESSION['nim'] ?? '';
    $nama   = $_SESSION['nama'] ?? '';

    // Ambil input user
    $judul  = mysqli_real_escape_string($conn, $_POST['judul'] ?? '');
    $lama   = mysqli_real_escape_string($conn, $_POST['lama_hari'] ?? '');
    $tanggal = date('Y-m-d');

    // Jika jurusan sudah dihapus dari sistem
    $jurusan = '-'; // biar tidak error di database

    // Validasi sederhana
    if($judul == '' || $lama == ''){
        echo "<script>alert('❌ Data belum lengkap!');window.location='dashboard.php?page=pinjam';</script>";
        exit;
    }

    // 🔥 INSERT AMAN (WAJIB pakai nama kolom)
    $query = mysqli_query($conn,"INSERT INTO peminjaman 
    (nim, nama, jurusan, judul_buku, tanggal_pinjam, lama_hari)
    VALUES('$nim','$nama','$jurusan','$judul','$tanggal','$lama')");

    // Cek hasil query
    if($query){
        echo "<script>alert('✅ Peminjaman berhasil!');window.location='dashboard.php?page=pinjam';</script>";
        exit;
    }else{
        echo "❌ Error: " . mysqli_error($conn);
    }
}
?>
