<?php
include '../koneksi.php';
wajibAdmin();

/* FILTER TANGGAL */
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$where = "";

if($dari != "" && $sampai != ""){
    $where = "WHERE tanggal_pinjam BETWEEN '$dari' AND '$sampai'";
}

/* DATA */
$q = mysqli_query($conn,"
SELECT p.*, b.judul_buku
FROM peminjaman p
LEFT JOIN buku b ON p.id_buku=b.id_buku
$where
ORDER BY p.id_pinjam DESC
");

/* TOTAL */
$total = mysqli_num_rows($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Peminjaman</title>
<style>
body{
margin:0;
font-family:Segoe UI;
background:#f4f6fa;
}
.wrap{
max-width:1200px;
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
input{
padding:12px;
border:1px solid #ddd;
border-radius:10px;
margin-right:10px;
}
button,a.btn{
padding:10px 18px;
border:none;
border-radius:10px;
cursor:pointer;
text-decoration:none;
display:inline-block;
}
.filter{background:#10b981;color:#fff;}
.print{background:#3b82f6;color:#fff;}
.back{background:#111;color:#fff;}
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
background:#ec4899;
color:#fff;
padding:5px 10px;
border-radius:20px;
font-size:12px;
}
@media print{
.no-print{display:none;}
body{background:#fff;}
.box{box-shadow:none;}
}
</style>
</head>
<body>

<div class="wrap">

<div class="box no-print">
<a href="dashboard.php" class="btn back">← Dashboard</a>
<h2>📝 Laporan Peminjaman Buku</h2>

<form method="get">
<input type="date" name="dari" value="<?= $dari ?>">
<input type="date" name="sampai" value="<?= $sampai ?>">
<button type="submit" class="filter">Filter</button>
<button type="button" onclick="window.print()" class="print">Print</button>
</form>
</div>

<div class="box">
<h2>📚 Data Laporan</h2>
<p>Total Data :
<span class="badge"><?= $total ?></span>
</p>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>

<?php
$no=1;
mysqli_data_seek($q,0);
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
<span class="badge" style="background:#10b981;">Kembali</span>
<?php }else{ ?>
<span class="badge">Dipinjam</span>
<?php } ?>
</td>
</tr>
<?php } ?>

</table>

</div>

</div>
</body>
</html>