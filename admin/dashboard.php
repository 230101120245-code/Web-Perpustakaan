<?php
/* =====================================================
   FILE : admin/dashboard.php
===================================================== */
include '../koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role']!='admin'){
    header("Location: ../index.php");
    exit;
}

$nama = $_SESSION['nama'];

/* =====================================================
   CRUD BUKU
===================================================== */
if(isset($_POST['tambah_buku'])){
    $judul    = aman($_POST['judul']);
    $kategori = aman($_POST['kategori']);
    $tahun    = aman($_POST['tahun']);

    mysqli_query($conn,"INSERT INTO buku(judul,kategori,tahun) VALUES('$judul','$kategori','$tahun')");
    header("Location: dashboard.php");
    exit;
}

if(isset($_POST['edit_buku'])){
    $id       = $_POST['id'];
    $judul    = aman($_POST['judul']);
    $kategori = aman($_POST['kategori']);
    $tahun    = aman($_POST['tahun']);

    mysqli_query($conn,"UPDATE buku SET judul='$judul',kategori='$kategori',tahun='$tahun' WHERE id='$id'");
    header("Location: dashboard.php");
    exit;
}

if(isset($_GET['hapus_buku'])){
    $id=$_GET['hapus_buku'];
    mysqli_query($conn,"DELETE FROM buku WHERE id='$id'");
    header("Location: dashboard.php");
    exit;
}

/* =====================================================
   CRUD ANGGOTA
===================================================== */
if(isset($_POST['tambah_anggota'])){
    $nim      = aman($_POST['nim']);
    $nama2    = aman($_POST['nama']);
    $jurusan  = aman($_POST['jurusan']);
    $alamat   = aman($_POST['alamat']);

    mysqli_query($conn,"INSERT INTO anggota(nim,nama,jurusan,alamat)
    VALUES('$nim','$nama2','$jurusan','$alamat')");
    
    header("Location: dashboard.php?page=anggota");
    exit;
}

if(isset($_POST['edit_anggota'])){
    $nim_lama = aman($_POST['nim_lama']);   // pakai nim lama sebagai kunci
    $nim      = aman($_POST['nim']);
    $nama2    = aman($_POST['nama']);
    $jurusan  = aman($_POST['jurusan']);
    $alamat   = aman($_POST['alamat']);

    mysqli_query($conn,"UPDATE anggota SET
    nim='$nim',
    nama='$nama2',
    jurusan='$jurusan',
    alamat='$alamat'
    WHERE nim='$nim_lama'");

    header("Location: dashboard.php?page=anggota");
    exit;
}

if(isset($_GET['hapus_anggota'])){
    $nim = aman($_GET['hapus_anggota']);

    mysqli_query($conn,"DELETE FROM anggota WHERE nim='$nim'");

    header("Location: dashboard.php?page=anggota");
    exit;
}

/* =====================================================
   STATISTIK
===================================================== */
$total_buku         = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM buku"));
$total_anggota      = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM anggota"));
$total_peminjaman   = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM peminjaman"));
$total_pengembalian = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pengembalian"));

$data = array_fill(0,12,0);

$q = mysqli_query($conn,"
SELECT MONTH(tanggal_pinjam) bulan, COUNT(*) total
FROM peminjaman
GROUP BY MONTH(tanggal_pinjam)
");

while($r=mysqli_fetch_assoc($q)){
    $data[$r['bulan']-1] = $r['total'];
}
/* =====================================================
   FOTO PROFIL
===================================================== */
$folder_upload = "../upload/";
if(!file_exists($folder_upload)){
    mkdir($folder_upload, 0777, true);
}

$foto_default = "../foto/default.png";
$foto_profil = $foto_default;

/* ambil foto dari database atau session */
if(!empty($dAdmin['foto'])){
    $foto_profil = "../foto/" . $dAdmin['foto'];
} elseif(isset($_SESSION['foto']) && $_SESSION['foto'] != ""){
    $foto_profil = $_SESSION['foto'];
}

/* upload foto */
if(isset($_POST['upload_foto'])){
    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];
    $error     = $_FILES['foto']['error'];

    if($error == 0){
        $ext = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $allowed = ['png','jpg','jpeg','webp'];

        if(in_array($ext,$allowed)){
            $nama_baru = "profil_" . time() . "." . $ext;
            $tujuan = $folder_upload . $nama_baru;

            if(move_uploaded_file($tmp_file, $tujuan)){
               mysqli_query($conn,"UPDATE admin SET foto='$nama_baru' WHERE nama='$nama'");

                if(isset($_SESSION['foto']) && $_SESSION['foto'] != $foto_default && file_exists($_SESSION['foto'])){
                    unlink($_SESSION['foto']);
                }

                $_SESSION['foto'] = $tujuan;

                header("Location: dashboard.php?page=profil");
                exit;
            }
        }
    }
}

/* hapus foto */
if(isset($_POST['hapus_foto'])){
    if(isset($_SESSION['foto']) && $_SESSION['foto'] != $foto_default && file_exists($_SESSION['foto'])){
        unlink($_SESSION['foto']);
    }

    unset($_SESSION['foto']);

    header("Location: dashboard.php?page=profil");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI,sans-serif;
}

body{
display:flex;
min-height:100vh;
background:linear-gradient(135deg,#ec4899,#f97316);
}

.sidebar{
width:260px;
background:rgba(255,255,255,.12);
backdrop-filter:blur(18px);
padding:22px;
color:#fff;
position:fixed;
height:100%;
}

.logo{
font-size:28px;
font-weight:bold;
margin-bottom:28px;
}

.menu a{
display:block;
padding:14px;
margin-bottom:10px;
border-radius:12px;
text-decoration:none;
color:#fff;
transition:.3s;
}

.menu a:hover,.menu a.active{
background:rgba(255,255,255,.18);
transform:translateX(5px);
}

.logout{
background:#f97316 !important;
}

.main{
margin-left:280px;
flex:1;
padding:28px;
}

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
flex-wrap:wrap;
gap:10px;
}

.search input{
width:320px;
padding:12px;
border:none;
border-radius:12px;
}

.profile{
background:rgba(255,255,255,.18);
padding:12px 18px;
border-radius:12px;
color:#fff;
font-weight:bold;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:25px;
}

.card{
background:#fff;
padding:22px;
border-radius:18px;
}

.card h3{
font-size:16px;
margin-bottom:8px;
}

.card p{
font-size:30px;
font-weight:bold;
color:#ec4899;
}

.box{
background:#fff;
padding:24px;
border-radius:18px;
margin-bottom:22px;
overflow:auto;
}

.box h2{
margin-bottom:15px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border-bottom:1px solid #eee;
text-align:left;
vertical-align:top;
}

th{
background:#f8f8f8;
}

input,select,textarea{
padding:8px;
border:1px solid #ddd;
border-radius:8px;
margin:3px;
width:100%;
}

textarea{
resize:vertical;
height:60px;
}

.btn{
padding:8px 14px;
border:none;
border-radius:8px;
cursor:pointer;
font-weight:bold;
color:#fff;
display:inline-block;
text-decoration:none;
transition:all .3s ease;
box-shadow:0 5px 10px rgba(0,0,0,.15);
}

.btn:hover{
transform:translateY(-3px) scale(1.04);
box-shadow:0 10px 20px rgba(0,0,0,.20);
}

.btn:active{
transform:scale(.96);
}

.tambah{background:#10b981;}
.edit{background:#3b82f6;}
.hapus{background:#ef4444;}
.download{background:#8b5cf6;}

.hidden{
display:none;
}

.foto{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
border:4px solid #ec4899;
margin-bottom:15px;
}

.status-aktif{
color:#10b981;
font-weight:bold;
}

.status-nonaktif{
color:#ef4444;
font-weight:bold;
}

@media(max-width:768px){
.sidebar{
width:100%;
height:auto;
position:relative;
}
.main{
margin-left:0;
}
}
</style>
</head>
<body>

<div class="sidebar">

<div class="logo">📚 BookBase</div>

<div class="menu">
<a href="#" class="active" onclick="showPage('dashboard')">🏠 Dashboard</a>
<a href="#" onclick="showPage('buku')">📚 Buku</a>
<a href="#" onclick="showPage('anggota')">👥 Anggota</a>
<a href="#" onclick="showPage('pinjam')">📖 Peminjaman</a>
<a href="#" onclick="showPage('kembali')">📕 Pengembalian</a>
<a href="#" onclick="showPage('laporan')">📝 Laporan</a>
<a href="#" onclick="showPage('profil')">👤 Profil Saya</a>
<a href="../logout.php" class="btn logout">🚪 Logout</a>
</div>

</div>

<div class="main">

<div class="topbar">
<div class="search">
<input type="text" placeholder="🔍 Cari data...">
</div>

<div class="profile">
👑 <?= $nama ?> / ADMIN
</div>
</div>

<!-- DASHBOARD -->
<div id="dashboardPage">

<div class="cards">

<div class="card">
<h3>📚Total Buku</h3>
<p><?= $total_buku ?></p>
</div>

<div class="card">
<h3>👤Total Anggota</h3>
<p><?= $total_anggota ?></p>
</div>

<div class="card">
<h3>📖Peminjaman</h3>
<p><?= $total_peminjaman ?></p>
</div>

<div class="card">
<h3>📕Pengembalian</h3>
<p><?= $total_pengembalian ?></p>
</div>

</div>

<div class="box">
<h2>📊 Statistik Peminjaman</h2>
<canvas id="chart"></canvas>
</div>

</div>

<!-- BUKU -->
<div id="bukuPage" class="hidden">
<div class="box">
<h2>📚 Data Buku</h2>

<form method="post">
<input type="text" name="judul" placeholder="Judul Buku" required>
<input type="text" name="kategori" placeholder="Kategori" required>
<input type="text" name="tahun" placeholder="Tahun" required>
<button class="btn tambah" name="tambah_buku">Tambah Buku</button>
</form>

<table>
<tr>
<th>No</th>
<th>Judul Buku</th>
<th>Kategori</th>
<th>Tahun</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$buku=mysqli_query($conn,"SELECT * FROM buku");
while($b=mysqli_fetch_assoc($buku)){
?>
<tr>
<form method="post">
<td><?= $no++ ?></td>
<td>
<input type="hidden" name="id" value="<?= $b['id'] ?>">
<input type="text" name="judul" value="<?= $b['judul'] ?>">
</td>
<td><input type="text" name="kategori" value="<?= $b['kategori'] ?>"></td>
<td><input type="text" name="tahun" value="<?= $b['tahun'] ?>"></td>
<td>
<button class="btn edit" name="edit_buku">Edit</button>
<a class="btn hapus" href="?hapus_buku=<?= $b['id'] ?>" onclick="return confirm('Hapus data buku?')">Hapus</a>
</td>
</form>
</tr>
<?php } ?>

</table>
</div>
</div>

<!-- ANGGOTA -->
<div id="anggotaPage" class="hidden">
<div class="box">
<h2>👥 Kelola Anggota</h2>

<form method="post">
<input type="text" name="nim" placeholder="NIM" required>
<input type="text" name="nama" placeholder="Nama" required>
<input type="text" name="jurusan" placeholder="Jurusan" required>
<textarea name="alamat" placeholder="Alamat" required></textarea>

<button class="btn tambah" name="tambah_anggota">Tambah</button>
</form>

<table>
<tr>
<th>No</th>
<th>NIM</th>
<th>Nama</th>
<th>Jurusan</th>
<th>Alamat</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$a=mysqli_query($conn,"SELECT * FROM anggota");

while($r=mysqli_fetch_assoc($a)){
?>
<tr>
<form method="post">

<td><?= $no++ ?></td>

<td>
<input type="hidden" name="nim_lama" value="<?= $r['nim']; ?>">
<input type="text" name="nim" value="<?= $r['nim']; ?>">
</td>

<td>
<input type="text" name="nama" value="<?= $r['nama']; ?>">
</td>

<td>
<input type="text" name="jurusan" value="<?= $r['jurusan']; ?>">
</td>

<td>
<textarea name="alamat"><?= $r['alamat']; ?></textarea>
</td>

<td>
<span class="status-aktif">Aktif</span>
</td>

<td>
<button class="btn edit" name="edit_anggota">Edit</button>

<a class="btn hapus"
href="?hapus_anggota=<?= $r['nim']; ?>"
onclick="return confirm('Yakin ingin menghapus data anggota ini?')">
Hapus
</a>

</td>

</form>
</tr>
<?php } ?>

</table>
</div>
</div>

<!-- PEMINJAMAN -->
<div id="pinjamPage" class="hidden">
<div class="box">
<h2>📖 Semua Peminjaman</h2>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Nama Buku</th>
<th>Tanggal</th>
<th>Jumlah</th>
</tr>

<?php
$no=1;
$p=mysqli_query($conn,"SELECT * FROM peminjaman");
while($r=mysqli_fetch_assoc($p)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['nama'] ?></td>
<td><?= $r['kode_buku'] ?></td>
<td><?= $r['tanggal_pinjam'] ?></td>
<td><?= $r['jumlah'] ?> jumlah buku</td>
</tr>
<?php } ?>

</table>
</div>
</div>

<!-- PENGEMBALIAN -->
<div id="kembaliPage" class="hidden">
<div class="box">
<h2>📕 Semua Pengembalian</h2>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Nama Buku</th>
<th>Tanggal_Pengembalian</th>
</tr>

<?php
$no=1;
$k=mysqli_query($conn,"SELECT * FROM pengembalian");
while($r=mysqli_fetch_assoc($k)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['nama'] ?></td>
<td><?= $r['kode_buku'] ?></td>
<td><?= $r['tanggal_kembali'] ?></td>
</tr>
<?php } ?>

</table>
</div>
</div>

<!-- LAPORAN -->
<div id="laporanPage" class="hidden">
<div class="box">
<h2>📝 Export Laporan</h2>

<p><a class="btn download" href="laporan_anggota.pdf" download>Download Data Anggota PDF</a></p><br>
<p><a class="btn download" href="laporan_peminjaman.xlsx" download>Download Data Peminjaman Excel</a></p><br>
<p><a class="btn download" href="laporan_pengembalian.pdf" download>Download Data Pengembalian PDF</a></p>

</div>
</div>

<!-- PROFIL -->
<div id="profilPage" class="hidden">
<div class="box" style="text-align:center;">
<h2>👤 Profil Saya</h2>

<img src="<?= $foto_profil ?>" class="foto">

<p><b>Nama :</b> <?= $nama ?></p>
<p><b>Tanggal Lahir :</b> 28-04-Rahasia</p>
<p><b>Jurusan :</b> Ilmu Perpustakaan Dan Informasi Islam</p>

<br>

<!-- FORM UPLOAD -->
<form method="post" enctype="multipart/form-data">

<input type="file" name="foto" required>

<br><br>

<button class="btn tambah"
type="submit"
name="upload_foto"
onclick="return confirm('Simpan, foto ini sudah disimpan?')">
Simpan
</button>

</form>

<br>

<!-- FORM HAPUS -->
<form method="post">

<button class="btn hapus"
type="submit"
name="hapus_foto"
onclick="return confirm('Yakin ingin menghapus foto profil?')">
Hapus
</button>

</form>

</div>
</div>

<script>
function showPage(page){

let all=[
'dashboard',
'buku',
'anggota',
'pinjam',
'kembali',
'laporan',
'profil'
];

all.forEach(function(id){
let el=document.getElementById(id+'Page');
if(el) el.classList.add('hidden');
});

document.getElementById(page+'Page').classList.remove('hidden');
}

/* AUTO OPEN HALAMAN SETELAH SIMPAN */
const urlParams = new URLSearchParams(window.location.search);
const page = urlParams.get('page');

if(page){
showPage(page);
}

/* CHART */
new Chart(document.getElementById('chart'),{
type:'bar',
data:{
labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
datasets:[{
label:'Peminjaman',
data:[<?= implode(",",$data) ?>],
backgroundColor:[
'#ec4899','#f97316','#10b981','#6366f1',
'#facc15','#06b6d4','#8b5cf6','#ef4444',
'#14b8a6','#84cc16','#d946ef','#f59e0b'
]
}]
}
});
</script>

</body>
</html>