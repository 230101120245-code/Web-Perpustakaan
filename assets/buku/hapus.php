<?php
include '../koneksi.php';

// cek apakah id ada
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // hapus data berdasarkan id
    $hapus = mysqli_query($conn, "DELETE FROM buku WHERE id='$id'");

    if($hapus){
        echo "<script>
                alert('📚 Data buku berhasil dihapus!');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Data buku gagal dihapus!');
                window.location='index.php';
              </script>";
    }

} else {
    header("Location: index.php");
    exit;
}
?>
