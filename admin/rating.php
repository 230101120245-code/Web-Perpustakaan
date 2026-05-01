<?php
include '../koneksi.php';
wajibAdmin();

/* HAPUS RATING */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);

    mysqli_query($conn,"DELETE FROM rating WHERE id_rating='$id'");
    header("Location: rating.php");
    exit;
}

/* TOTAL DATA */
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM rating"));

/* RATA-RATA NILAI */
$rata = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT AVG(bintang) as avg_rating FROM rating
"));

$avg = round($rata['avg_rating'] ?? 0,1);

/* DATA RATING */
$q = mysqli_query($conn,"
SELECT r.*, b.judul_buku
FROM rating r
LEFT JOIN buku b ON r.id_buku = b.id_buku
ORDER BY r.id_rating DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rating Buku</title>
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
a.btn{
padding:10px 18px;
border-radius:10px;
text-decoration:none;
display:inline-block;
color:#fff;
}
.back{background:#111;}
.del{background:#ef4444;}
.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-top:20px;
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
font-size:28px;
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
.star{
color:#f59e0b;
font-size:18px;
}
</style>
</head>
<body>

<div class="wrap">

<div class="box">
<a href="dashboard.php" class="btn back">← Dashboard</a>
<h2>⭐ Rating Buku</h2>

<div class="grid">

<div class="card">
<h3>Total Rating</h3>
<p><?= $total ?></p>
</div>

<div class="card">
<h3>Rata-rata Nilai</h3>
<p><?= $avg ?> ⭐</p>
</div>

</div>
</div>

<div class="box">
<h2>📚 Daftar Rating Pengguna</h2>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Buku</th>
<th>Bintang</th>
<th>Ulasan</th>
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
<td class="star">
<?php
for($i=1;$i<=($d['bintang'] ?? 0);$i++){
    echo "⭐";
}
?>
</td>
<td><?= $d['ulasan'] ?? '-' ?></td>
<td>
<a href="?hapus=<?= $d['id_rating'] ?>"
class="btn del"
onclick="return confirm('Hapus rating ini?')">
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