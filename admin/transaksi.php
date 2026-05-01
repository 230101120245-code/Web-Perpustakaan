<?php
/* =========================================================
   FILE : admin/transaksi.php
   ADMIN - DATA PEMINJAMAN & PENGEMBALIAN
========================================================= */
include '../koneksi.php';
wajibAdmin();

/* UBAH STATUS MENJADI KEMBALI */
if(isset($_GET['kembali'])){
    $id = intval($_GET['kembali']);

    mysqli_query($conn,"
        UPDATE peminjaman SET
        status='kembali',
        tanggal_kembali=CURDATE()
        WHERE id_pinjam='$id'
    ");

    header("Location: transaksi.php");
    exit;
}

/* HAPUS DATA */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);

    mysqli_query($conn,"
        DELETE FROM peminjaman
        WHERE id_pinjam='$id'
    ");

    header("Location: transaksi.php");
    exit;
}

/* TOTAL */
$total_pinjam = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM peminjaman WHERE status='dipinjam'
"));

$total_kembali = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM peminjaman WHERE status='kembali'
"));

$total_semua = mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM peminjaman
"));

/* DATA */
$q = mysqli_query($conn,"
SELECT p.*, b.judul_buku
FROM peminjaman p
LEFT JOIN buku b ON p.id_buku=b.id_buku
ORDER BY p.id_pinjam DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi</title>
<style>
body{
margin:0;
font-family:Segoe UI;
background:#f4f6fa;
}
.wrap{
max-width:1250px;
margin:auto;
padding:30px;
}
.box{
background:#fff;
padding:25px;
border-radius:15px;
box-shadow:0 8px 18px rgba(0,0,0,.08);
margin-bottom:25px;
}
a.btn{
padding:10px 16px;
border-radius:10px;
text-decoration:none;
display:inline-block;
color:#fff;
font-size:14px;
}
.back{background:#111;}
.ok{background:#10b981;}
.del{background:#ef4444;}
.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
}
.card{
background:#fafafa;
padding:20px;
border-radius:14px;
}
.card h3{
margin:0 0 10px;
font-size:16px;
color:#666;
}
.card p{
font-size:30px;
margin:0;
font-weight:bold;
color:#ec4899;
}
table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}
th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}
th{
background:#fafafa;
}
.badge{
padding:5px 10px;
border-radius:20px;
font-size:12px;
color:#fff;
}
.pinjam{background:#f59e0b;}
.kembali{background:#10b981;}
</style>
</head>
<body>

<div class="wrap">

<div class="box">
<a href="dashboard.php" class="btn back">← Dashboard</a>
<h2>📖 Data Transaksi Buku</h2>

<div class="grid">

<div class="card">
<h3>Total Semua</h3>
<p><?= $total_semua ?></p>
</div>

<div class="card">
<h3>Masih Dipinjam</h3>
<p><?= $total_pinjam ?></p>
</div>

<div class="card">
<h3>Sudah Kembali</h3>
<p><?= $total_kembali ?></p>
</div>

</div>
</div>

<div class="box">
<h2>📚 Riwayat Peminjaman</h2>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?? '-' ?></td>
<td><?= $d['judul_buku'] ?? '-' ?></td>
<td><?= $d['tanggal_pinjam'] ?? '-' ?></td>
<td><?= $d['tanggal_kembali'] ?? '-' ?></td>
<td>
<?php if(($d['status'] ?? '') == 'kembali'){ ?>
<span class="badge kembali">Kembali</span>
<?php }else{ ?>
<span class="badge pinjam">Dipinjam</span>
<?php } ?>
</td>
<td>

<?php if(($d['status'] ?? '') != 'kembali'){ ?>
<a href="?kembali=<?= $d['id_pinjam'] ?>"
class="btn ok"
onclick="return confirm('Konfirmasi buku sudah kembali?')">
Kembalikan
</a>
<?php } ?>

<a href="?hapus=<?= $d['id_pinjam'] ?>"
class="btn del"
onclick="return confirm('Hapus transaksi ini?')">
Hapus
</a>

</td>
</tr>
<?php } ?>

</table>

</div>

</div>
</body>
</html>