<?php
session_start();
include '../koneksi.php';

/* CEK LOGIN ADMIN */
if(!isset($_SESSION['login']) || $_SESSION['role']!='admin'){
    header("Location: ../index.php");
    exit;
}

/* =========================
   TAMBAH PEMINJAMAN
========================= */
if(isset($_POST['tambah'])){

    $anggota = $_POST['anggota'];
    $buku    = $_POST['buku'];
    $tanggal = date('Y-m-d');
    $lama    = $_POST['lama'];

    mysqli_query($conn,"
    INSERT INTO peminjaman(anggota_id,buku_id,tanggal_pinjam,lama_hari)
    VALUES('$anggota','$buku','$tanggal','$lama')
    ");

    header("Location:peminjaman.php");
    exit;
}

/* =========================
   HAPUS
========================= */
if(isset($_GET['hapus'])){
    $id=$_GET['hapus'];

    mysqli_query($conn,"DELETE FROM peminjaman WHERE id='$id'");
    header("Location:peminjaman.php");
    exit;
}

/* =========================
   DATA
========================= */
$data = mysqli_query($conn,"
SELECT p.*, a.nama, b.judul 
FROM peminjaman p
JOIN anggota a ON p.anggota_id=a.id
JOIN buku b ON p.buku_id=b.id
ORDER BY p.id DESC
");

/* DATA DROPDOWN */
$anggota = mysqli_query($conn,"SELECT * FROM anggota");
$buku    = mysqli_query($conn,"SELECT * FROM buku");

?>

<!DOCTYPE html>
<html>
<head>
<title>Peminjaman</title>

<style>
body{
    font-family:Segoe UI;
    background:#f5f5f5;
    padding:20px;
}

h2{
    margin-bottom:15px;
}

.box{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

input,select{
    padding:8px;
    margin:5px 0;
    width:100%;
    border:1px solid #ddd;
    border-radius:6px;
}

button{
    padding:8px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    background:#10b981;
    color:white;
}

.delete{
    background:#ef4444;
    color:white;
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border-bottom:1px solid #eee;
}

th{
    background:#f8f8f8;
}
</style>
</head>
<body>

<h2>📖 Data Peminjaman</h2>

<!-- FORM TAMBAH -->
<div class="box">
<form method="post">

<label>Nama Anggota</label>
<select name="anggota" required>
<option value="">-- Pilih Anggota --</option>
<?php while($a=mysqli_fetch_assoc($anggota)){ ?>
<option value="<?= $a['id'] ?>"><?= $a['nama'] ?></option>
<?php } ?>
</select>

<label>Buku</label>
<select name="buku" required>
<option value="">-- Pilih Buku --</option>
<?php while($b=mysqli_fetch_assoc($buku)){ ?>
<option value="<?= $b['id'] ?>"><?= $b['judul'] ?></option>
<?php } ?>
</select>

<label>Lama Pinjam (hari)</label>
<input type="number" name="lama" required>

<br><br>
<button name="tambah">+ Tambah Peminjaman</button>

</form>
</div>

<!-- TABEL -->
<div class="box">
<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tanggal</th>
<th>Lama</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['judul'] ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>
<td><?= $d['lama_hari'] ?> hari</td>
<td>
<a href="?hapus=<?= $d['id'] ?>" class="delete" onclick="return confirm('Hapus?')">Hapus</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>
