<?php 
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $judul    = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $penulis  = mysqli_real_escape_string($conn, $_POST['penulis']);
    $rating   = mysqli_real_escape_string($conn, $_POST['rating']);

    mysqli_query($conn,"INSERT INTO buku(judul,kategori,penulis,rating) 
    VALUES('$judul','$kategori','$penulis','$rating')");

    header("location:index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Buku</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(45deg, #ec4899, #f97316);
}
.container{
    width:100%;
    max-width:500px;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(15px);
    padding:35px;
    border-radius:20px;
    box-shadow:0 8px 30px rgba(0,0,0,.25);
    color:#fff;
}
h2{
    text-align:center;
    margin-bottom:25px;
}
input, select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:10px;
    outline:none;
}
.btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
    transition:.3s;
}
.btn-save{
    background:#fff;
    color:#ec4899;
}
.btn-save:hover{
    transform:scale(1.03);
}
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#fff;
    text-decoration:none;
}
</style>
</head>
<body>

<div class="container">
    <h2>📚 Tambah Buku</h2>

    <form method="post">
        <input type="text" name="judul" placeholder="Masukkan Judul Buku" required>

        <input type="text" name="kategori" placeholder="Masukkan Kategori Buku" required>

        <input type="text" name="penulis" placeholder="Masukkan Nama Penulis" required>

        <select name="rating" required>
            <option value="">Pilih Rating Buku</option>
            <option value="⭐">⭐</option>
            <option value="⭐⭐">⭐⭐</option>
            <option value="⭐⭐⭐">⭐⭐⭐</option>
            <option value="⭐⭐⭐⭐">⭐⭐⭐⭐</option>
            <option value="⭐⭐⭐⭐⭐">⭐⭐⭐⭐⭐</option>
        </select>

        <button type="submit" name="simpan" class="btn btn-save">💾 Simpan Buku</button>
    </form>

    <a href="index.php" class="back">⬅ Kembali</a>
</div>

</body>
</html>
