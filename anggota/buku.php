<?php
include '../koneksi.php';

if(!isset($_SESSION['login']) || $_SESSION['role']!='anggota'){
    header("Location: ../index.php");
    exit;
}

$buku = mysqli_query($conn,"SELECT * FROM buku ORDER BY id DESC");
?>

<div class="box">
    <h2>📚 Data Buku</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tahun</th>
            <th>Rating</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($b=mysqli_fetch_assoc($buku)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $b['judul'] ?></td>
            <td><?= $b['kategori'] ?></td>
            <td><?= $b['tahun'] ?></td>

            <td>
                <?php
                $judul = $b['judul'];
                $qRating = mysqli_query($conn,"
                    SELECT AVG(rating) as rata 
                    FROM rating 
                    WHERE judul_buku='$judul'
                ");
                $dRating = mysqli_fetch_assoc($qRating);
                $rata = round($dRating['rata'],1);

                echo $rata ? "⭐ ".$rata : "Belum ada";
                ?>
            </td>

            <td style="display:flex; gap:5px;">
                <!-- Tombol Pinjam -->
                <form action="pinjam.php" method="post">
                    <input type="hidden" name="judul" value="<?= $b['judul'] ?>">
                    <input type="hidden" name="lama_hari" value="7">
                    <button type="submit" name="pinjam" class="btn">
                        Pinjam
                    </button>
                </form>

                <!-- Tombol Rating -->
                <form action="rating.php" method="post">
                    <input type="hidden" name="judul_buku" value="<?= $b['judul'] ?>">

                    <select name="rating" required>
                        <option value="">⭐</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>

                    <button type="submit" name="submit_rating" class="btn">
                        Nilai
                    </button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
