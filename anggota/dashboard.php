<?php
ob_start();
session_start();

include '../koneksi.php';

// CEK LOGIN
if(!isset($_SESSION['login']) || $_SESSION['role']!='anggota'){
    header("Location: ../index.php");
    exit;
}

// AMAN
$nama = $_SESSION['nama'] ?? '';
$nim  = $_SESSION['nim'] ?? '';

/* =========================
   INPUT PEMINJAMAN
========================= */
if(isset($_POST['tambah_pinjam'])){
    $kode_buku = $_POST['kode_buku'];
    $tanggal   = $_POST['tanggal'];
    $jumlah    = $_POST['jumlah'];

    $query = "INSERT INTO peminjaman 
    (nim,nama,kode_buku,tanggal_pinjam,tanggal_kembali,jumlah,status,denda,keterangan)
    VALUES
    ('$nim','$nama','$kode_buku','$tanggal',NULL,'$jumlah','dipinjam','0','-')";
        
    if(!mysqli_query($conn,$query)){
        die("Error: " . mysqli_error($conn));
    }

}


/* =========================
   INPUT PENGEMBALIAN
========================= */
if(isset($_POST['tambah_kembali'])){
    $kode_buku = $_POST['kode_buku'];
    $tanggal   = $_POST['tanggal_kembali'];

    $query = "INSERT INTO pengembalian
    (nim,nama,kode_buku,tanggal_kembali,status)
    VALUES
    ('$nim','$nama','$kode_buku','$tanggal',NULL)";
        
    if(!mysqli_query($conn,$query)){
        die("Error: " . mysqli_error($conn));
    }
}

/* =========================
   DATA
========================= */
$total_buku = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM buku"));

$total_pinjam = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM peminjaman WHERE nim='$nim'
"));

$total_kembali = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM pengembalian WHERE nim='$nim'
"));

$buku = mysqli_query($conn,"SELECT * FROM buku ORDER BY id DESC");

$riwayat = mysqli_query($conn,"
SELECT * FROM peminjaman 
WHERE nim='$nim'
ORDER BY tanggal_pinjam DESC
");

$kembali = mysqli_query($conn,"
SELECT * FROM pengembalian
WHERE nim='$nim'
ORDER BY tanggal_kembali DESC
");

/* =========================
   FOTO
========================= */
$folder_upload = "../upload/";
if(!file_exists($folder_upload)){
    mkdir($folder_upload,0777,true);
}

$foto_default = "../img/default.png";
$foto_profil = $foto_default;

if(isset($_SESSION['foto']) && $_SESSION['foto']!=""){
    $foto_profil = $_SESSION['foto'];
}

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
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Anggota</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Segoe UI;}
body{display:flex;min-height:100vh;background:linear-gradient(135deg,#ec4899,#f97316);}

.sidebar{
width:250px;background:rgba(255,255,255,.12);
backdrop-filter:blur(15px);padding:20px;color:#fff;position:fixed;height:100%;
}
.logo{font-size:28px;font-weight:bold;margin-bottom:25px;}

.menu a{
display:block;padding:12px;margin-bottom:10px;border-radius:10px;
text-decoration:none;color:#fff;transition:.3s;
}
.menu a:hover,.menu a.active{
background:rgba(255,255,255,.18);
transform:translateX(5px);
}

.main{margin-left:270px;flex:1;padding:25px;}

.topbar{display:flex;justify-content:space-between;margin-bottom:20px;}

.profile-box{
background:rgba(255,255,255,.2);
padding:10px 15px;border-radius:10px;color:#fff;
}

.cards{
display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;margin-bottom:20px;
}

.card{
background:#fff;padding:20px;border-radius:15px;
transition:.3s;
}
.card:hover{
transform:translateY(-5px);
box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.card p{font-size:28px;font-weight:bold;color:#ec4899;}

.box{
background:#fff;padding:20px;border-radius:15px;margin-bottom:20px;
}

table{width:100%;border-collapse:collapse;}
th,td{padding:10px;border-bottom:1px solid #eee;}
th{background:#f8f8f8;}

.hidden{display:none;}

.foto{
width:120px;height:120px;border-radius:50%;
object-fit:cover;border:4px solid #ec4899;margin-bottom:15px;
}

/* 🔥 BUTTON ANIMASI */
.btn{
padding:10px;border:none;border-radius:10px;
cursor:pointer;color:#fff;width:100%;
transition:.3s;
}

.btn:hover{
transform:scale(1.05);
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

.btn:active{
transform:scale(0.95);
}

.tambah{background:#10b981;}

/* FORM */
.form-vertical{
max-width:500px;
}
.form-vertical input{
width:100%;
display:block;
padding:10px;
margin-bottom:12px;
border-radius:10px;
border:1px solid #ddd;
transition:.3s;
}
.form-vertical input:focus{
border-color:#ec4899;
outline:none;
box-shadow:0 0 5px rgba(236,72,153,0.4);
}
</style>
</head>
<body>

<div class="sidebar">
<div class="logo">📚 BookBase</div>
<div class="menu">
<a href="#" onclick="showPage('dashboard')" class="active">🏠 Dashboard</a>
<a href="#" onclick="showPage('buku')">📚 Buku</a>
<a href="#" onclick="showPage('pinjam')">📖 Peminjaman</a>
<a href="#" onclick="showPage('kembali')">📕 Pengembalian</a>
<a href="#" onclick="showPage('profil')">👤 Profil</a>
<a href="../logout.php">🚪 Logout</a>
</div>
</div>

<div class="main">

<div class="topbar">
<h2 style="color:white;">✨ Selamat Datang</h2>
<div class="profile-box">👋 <?= $nama ?></div>
</div>

<!-- DASHBOARD -->
<div id="dashboardPage">
<div class="cards">
<div class="card"><h3>📚 Total Buku</h3><p><?= $total_buku ?></p></div>
<div class="card"><h3>📖 Total Pinjam</h3><p><?= $total_pinjam ?></p></div>
<div class="card"><h3>📕 Total Kembali</h3><p><?= $total_kembali ?></p></div>
</div>
</div>

<!-- BUKU -->
<div id="bukuPage" class="hidden">
<div class="box">
<h2>📚 Data Buku</h2>
<table>
<tr><th>No</th><th>Judul</th><th>Kategori</th><th>Tahun</th></tr>
<?php $no=1; while($b=mysqli_fetch_assoc($buku)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $b['judul'] ?></td>
<td><?= $b['kategori'] ?></td>
<td><?= $b['tahun'] ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>

<!-- PEMINJAMAN -->
<div id="pinjamPage" class="hidden">
<div class="box">
<h2>📖 Peminjaman</h2>
<form method="post" class="form-vertical">
<input type="text" value="<?= $nama ?>" readonly>
<input type="text" name="kode_buku" placeholder="📚Judul Buku" required>
<input type="date" name="tanggal" required>
<input type="number" name="jumlah" placeholder=" jumlah buku" required>
<button class="btn tambah" name="tambah_pinjam">➕ Tambah Peminjaman</button>
</form>

<br>

<table>
<tr>
<th>No</th><th>Nama</th><th>Nama Buku</th><th>Tanggal</th><th>Jumlah</th><th>Status</th>
</tr>

<?php $no=1; while($r=mysqli_fetch_assoc($riwayat)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['nama'] ?></td>
<td><?= $r['kode_buku'] ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['jumlah'] ?></td>
<td><?= $r['status'] ?></td>
</tr>
<?php } ?>

</table>
</div>
</div>

<!-- PENGEMBALIAN -->
<div id="kembaliPage" class="hidden">
<div class="box">
<h2>📕 Pengembalian</h2>

<form method="post" class="form-vertical">
<input type="text" value="<?= $nama ?>" readonly>
<input type="text" name="kode_buku" placeholder="📚Judul Buku" required>
<input type="date" name="tanggal_kembali" required>
<button class="btn tambah" name="tambah_kembali">✅ Tambah Pengembalian</button>
</form>

<br>

<table>
<tr>
<th>No</th><th>Nama</th><th>Nama Buku</th><th>Tanggal Kembali</th>
</tr>

<?php $no=1; while($k=mysqli_fetch_assoc($kembali)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $k['nama'] ?></td>
<td><?= $k['kode_buku'] ?></td>
<td><?= $k['tanggal_kembali'] ?></td>
</tr>
<?php } ?>

</table>

</div>
</div>

<!-- PROFIL -->
<div id="profilPage" class="hidden">
<div class="box" style="text-align:center;">
<h2>👤 Profil</h2>
<img src="<?= $foto_profil ?>" class="foto">
<p><?= $nama ?></p>
<p><?= $nim ?></p>

<form method="post" enctype="multipart/form-data">
<input type="file" name="foto" required><br><br>
<button type="submit" name="upload_foto" class="btn">📤 Upload</button>
</form>
</div>
</div>

</div>

<script>
function showPage(page){
let all=['dashboard','buku','pinjam','kembali','profil'];
all.forEach(function(id){
let el=document.getElementById(id+'Page');
if(el) el.classList.add('hidden');
});
document.getElementById(page+'Page').classList.remove('hidden');
}
</script>

</body>
</html>
