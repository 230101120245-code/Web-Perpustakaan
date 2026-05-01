<?php
include 'koneksi.php';

// ambil data peminjaman per bulan
$query = mysqli_query($conn, "
    SELECT MONTH(tanggal_pinjam) AS bulan, COUNT(*) AS total
    FROM peminjaman
    GROUP BY MONTH(tanggal_pinjam)
");

$data = array_fill(1, 12, 0);

while ($row = mysqli_fetch_assoc($query)) {
    $data[$row['bulan']] = (int)$row['total'];
}

echo json_encode(array_values($data));
?>
