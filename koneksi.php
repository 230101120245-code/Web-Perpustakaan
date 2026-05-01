<?php
/* =====================================================
   KONEKSI.PHP - V5 ULTRA PREMIUM FINAL
   Sistem Perpustakaan Digital
===================================================== */

/* ==========================================
   START SESSION JIKA BELUM AKTIF
========================================== */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ==========================================
   TIMEZONE INDONESIA
========================================== */
date_default_timezone_set('Asia/Makassar');

/* ==========================================
   KONFIGURASI DATABASE
========================================== */
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "perpustakaan";

/* ==========================================
   KONEKSI MYSQLI
========================================== */
$conn = mysqli_connect($host, $user, $pass, $dbname);

/* ==========================================
   CEK KONEKSI
========================================== */
if (!$conn) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}

/* ==========================================
   SET UTF-8 SUPPORT
========================================== */
mysqli_set_charset($conn, "utf8");

/* ==========================================
   FUNGSI LOGIN
========================================== */

/* Cek Sudah Login */
function sudahLogin(){
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

/* Cek Admin */
function isAdmin(){
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}

/* Cek Anggota */
function isAnggota(){
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'anggota');
}

/* ==========================================
   WAJIB LOGIN
========================================== */
function wajibLogin(){

    if(!isset($_SESSION['login'])){
        header("Location: index.php");
        exit;
    }

}

/* ==========================================
   WAJIB ADMIN
========================================== */
function wajibAdmin(){

    if(
        !isset($_SESSION['login']) ||
        !isset($_SESSION['role']) ||
        $_SESSION['role'] !== 'admin'
    ){
        header("Location: ../index.php");
        exit;
    }

}

/* ==========================================
   WAJIB ANGGOTA
========================================== */
function wajibAnggota(){

    if(
        !isset($_SESSION['login']) ||
        !isset($_SESSION['role']) ||
        $_SESSION['role'] !== 'anggota'
    ){
        header("Location: ../index.php");
        exit;
    }

}

/* ==========================================
   AMANKAN INPUT
========================================== */
function aman($data){
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

/* ==========================================
   FORMAT RUPIAH
========================================== */
function rupiah($angka){
    return "Rp " . number_format($angka,0,',','.');
}

/* ==========================================
   FORMAT TANGGAL INDONESIA
========================================== */
function tglIndonesia($tanggal){

    if($tanggal == "" || $tanggal == "0000-00-00"){
        return "-";
    }

    return date('d-m-Y', strtotime($tanggal));
}

/* ==========================================
   FLASH MESSAGE
========================================== */
function setFlash($pesan){
    $_SESSION['flash'] = $pesan;
}

function getFlash(){

    if(isset($_SESSION['flash'])){
        $msg = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $msg;
    }

    return "";
}

/* ==========================================
   TOTAL DATA
========================================== */
function totalData($table){
    global $conn;

    $q = mysqli_query($conn,"SELECT * FROM $table");
    return mysqli_num_rows($q);
}

/* ==========================================
   NAMA LOGIN USER
========================================== */
function namaLogin(){
    return $_SESSION['nama'] ?? 'Guest';
}

/* ==========================================
   ROLE LOGIN
========================================== */
function roleLogin(){
    return $_SESSION['role'] ?? '-';
}

?>