<?php
/* =========================================================
   DATA USER / HAPUS / EDIT
========================================================= */
include '../koneksi.php';
wajibAdmin();

/* HAPUS USER */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);

    mysqli_query($conn,"DELETE FROM users WHERE id='$id'");
    header("Location: anggota.php");
    exit;
}

/* UPDATE USER */
if(isset($_POST['update'])){
    $id       = intval($_POST['id']);
    $username = aman($_POST['username']);
    $password = aman($_POST['password']);

    mysqli_query($conn,"
        UPDATE users SET
        username='$username',
        password='$password'
        WHERE id='$id'
    ");

    header("Location: anggota.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Anggota</title>
<style>
body{
margin:0;
font-family:Segoe UI;
background:#f4f6fa;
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
a.btn,button{
padding:10px 18px;
border:none;
border-radius:10px;
cursor:pointer;
text-decoration:none;
display:inline-block;
}
.back{background:#111;color:#fff;}
.edit{background:#f59e0b;color:#fff;}
.del{background:#ef4444;color:#fff;}
.save{background:#10b981;color:#fff;}
input{
width:100%;
padding:12px;
margin:8px 0;
border:1px solid #ddd;
border-radius:10px;
}
table{
width:100%;
border-collapse:collapse;
}
th,td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}
th{
background:#fafafa;
}
</style>
</head>
<body>

<div class="wrap">

<div class="box">
<a href="dashboard.php" class="btn back">← Dashboard</a>
<h2>👥 Data Anggota</h2>

<table>
<tr>
<th>No</th>
<th>Username</th>
<th>Password</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$q=mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
while($d=mysqli_fetch_assoc($q)){
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['username'] ?></td>
<td><?= $d['password'] ?></td>
<td>
<a href="?edit=<?= $d['id'] ?>" class="btn edit">Edit</a>
<a href="?hapus=<?= $d['id'] ?>" class="btn del"
onclick="return confirm('Hapus user ini?')">Hapus</a>
</td>
</tr>
<?php } ?>

</table>
</div>

<?php
if(isset($_GET['edit'])){
$id = intval($_GET['edit']);
$e = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$id'"));
?>

<div class="box">
<h2>✏ Edit User</h2>

<form method="post">
<input type="hidden" name="id" value="<?= $e['id'] ?>">
<input type="text" name="username" value="<?= $e['username'] ?>" required>
<input type="text" name="password" value="<?= $e['password'] ?>" required>
<button type="submit" name="update" class="save">Update</button>
</form>

</div>

<?php } ?>

</div>
</body>
</html>