<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Buku</title>
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<div class="page">
    <h1>📚 Data Buku</h1>

    <a href="tambah.php" class="btn">+ Tambah Buku</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Aksi</th>
        </tr>
        <tr>
            <td>1</td>
            <td>Psikologi Uang</td>
            <td>Morgan Housel</td>
            <td>
                <a href="edit.php" class="edit">Edit</a>
                <a href="hapus.php" class="hapus">Hapus</a>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
