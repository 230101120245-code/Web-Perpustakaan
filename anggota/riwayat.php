<?php
include '../koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role']!='anggota'){
    header("Location: ../index.php");
    exit;
}

$nim = isset($_SESSION['nim']) ? $_SESSION['nim'] : '';

/* Riwayat Pinjam */
$riwayat = mysqli_query($conn,"
SELECT * FROM peminjaman
WHERE nim='$nim'
ORDER BY tanggal_pinjam DESC
");

/* Riwayat Kembali */
$kembali = mysqli_query($conn,"
SELECT * FROM pengembalian
WHERE nim='$nim'
ORDER BY tanggal_kembali DESC
");
?>

<div class="box">
    <h2>📖 Riwayat Peminjaman</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Lama</th>
        </tr>

        <?php $no=1; while($r=mysqli_fetch_assoc($riwayat)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['judul_buku'] ?></td>
            <td><?= $r['tanggal_pinjam'] ?></td>
            <td><?= $r['lama_hari'] ?> Hari</td>
        </tr>
        <?php } ?>
    </table>
</div>

<div class="box">
    <h2>📕 Riwayat Pengembalian</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Tanggal Kembali</th>
        </tr>

        <?php $no=1; while($k=mysqli_fetch_assoc($kembali)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $k['judul_buku'] ?></td>
            <td><?= $k['tanggal_kembali'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
