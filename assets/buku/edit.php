<?php include '../koneksi.php'; 
$id=$_GET['id'];

$data=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM buku WHERE id=$id"));

if(isset($_POST['update'])){
mysqli_query($conn,"UPDATE buku SET judul='$_POST[judul]' WHERE id=$id");
header("location:index.php");
}
?>

<form method="post">
<input name="judul" value="<?= $data['judul'] ?>">
<button name="update">Update</button>
</form>