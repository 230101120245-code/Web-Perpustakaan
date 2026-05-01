<?php
include '../koneksi.php';
wajibAdmin();

/* TAMBAH */
if(isset($_POST['tambah'])){
    $judul  = aman($_POST['judul']);
    $penulis= aman($_POST['penulis']);
    $stok   = aman($_POST['stok']);

    mysqli_query($conn,"
        INSERT INTO buku(judul_buku,penulis,stok)
        VALUES('$judul','$penulis','$stok')
    ");

    header("Location:buku.php");
    exit;
}

/* HAPUS */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);

    mysqli_query($conn,"DELETE FROM buku WHERE id_buku='$id'");
    header("Location:buku.php");
    exit;
}

/* EDIT */
if(isset($_POST['update'])){
    $id      = intval($_POST['id']);
    $judul   = aman($_POST['judul']);
    $penulis = aman($_POST['penulis']);
    $stok    = aman($_POST['stok']);

    mysqli_query($conn,"
        UPDATE buku SET
        judul_buku='$judul',
        penulis='$penulis',
        stok='$stok'
        WHERE id_buku='$id'
    ");

    header("Location:buku.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Buku</title>
<style>
body{
margin:0;
font-family:Segoe UI;
background:#f5f6fa;
}
.wrap{
max-width:1100px;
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
width:100%;
padding:12px;
margin:8px 0;
border:1px solid #ddd;
border-radius:10px;
}
button,a.btn{
padding:10px 18px;
border:none;
border-radius:10px;
cursor:pointer;
text-decoration:none;
display:inline-block;
}
.save{background:#10b981;color:#fff;}
.edit{background:#f59e0b;color:#fff;}
.del{background:#ef4444;color:#fff;}
.back{background:#111;color:#fff;}
table{
width:100%;
border-collapse:collapse;
}
th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}
th{background:#fafafa;}
</style>
</head>
<body>

<div class="wrap">

<div class="box">
<a href="dashboard.php" class="btn back">← Dashboard</a>
<h2>📚 Tambah Buku</h2>

<form method="post">
<input type="text" name="judul" placeholder="Judul Buku" required>
<input type="text" name="penulis" placeholder="Penulis" required>
<input type="number" name="stok" placeholder="Stok" required>
<button type="submit" name="tambah" class="save">Simpan</button>
</form>
</div>

<div class="box">
<h2>📘 Data Buku</h2>

<table>
<tr>
<th>No</th>
<th>Judul</th>
<th>Penulis</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$q=mysqli_query($conn,"SELECT * FROM buku ORDER BY id_buku DESC");
while($d=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['judul_buku'] ?></td>
<td><?= $d['penulis'] ?></td>
<td><?= $d['stok'] ?></td>
<td>
<a href="?edit=<?= $d['id_buku'] ?>" class="btn edit">Edit</a>
<a href="?hapus=<?= $d['id_buku'] ?>" class="btn del"
onclick="return confirm('Hapus buku ini?')">Hapus</a>
</td>
</tr>
<?php } ?>

</table>
</div>

<?php
if(isset($_GET['edit'])){
$id = intval($_GET['edit']);
$e  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM buku WHERE id_buku='$id'"));
?>

<div class="box">
<h2>✏ Edit Buku</h2>

<form method="post">
<input type="hidden" name="id" value="<?= $e['id_buku'] ?>">
<input type="text" name="judul" value="<?= $e['judul_buku'] ?>" required>
<input type="text" name="penulis" value="<?= $e['penulis'] ?>" required>
<input type="number" name="stok" value="<?= $e['stok'] ?>" required>
<button type="submit" name="update" class="save">Update</button>
</form>

</div>

<?php } ?>

</div>
</body>
</html>