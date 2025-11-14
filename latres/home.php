<?php 
include "koneksi.php";

session_start();


$film = mysqli_query($konek, "SELECT * FROM film");
$total = mysqli_fetch_assoc(mysqli_query($konek, "SELECT SUM(harga_tiket) AS total FROM film"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="tampilan.css">
</head>
<body>
   <div class = "header">
    <div class="container ms-4">
        <div class="row align-items-center">
            <div class="col">
                <h1>Manajemen Film Bioskop</h1>
                <span>Selamat Datang <b>Paksi</b> | <a href="logout.php" class="link-light link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Logout</a></p></span>
            </div>
        </div>
    </div>
   </div>
   <div class="container ms-4 mt-4">
        <a href="tambah.php"><button type="button" class="btn btn-success">Tambah Film</button></a>
   </div>
   <div class="container ms-4 mt-4">
    <table border="1" cellspacing="0" cellpedding="20">
        <tr bgcolor="blue" align="center">
            <th style="color : white;">ID</th>
            <th style="color : white;">Judul Film</th>
            <th style="color : white;">Sutradara</th>
            <th style="color : white;">Harga Tiket</th>
            <th style="color : white;">Aksi</th>
        </tr>
       <?php $total=0; $nomer=0; while ($d = mysqli_fetch_assoc($film)) { $nomer++; ?>
<tr>
    <td><?= $nomer ?></td>
    <td><?= $d['judul_film'] ?></td>
    <td><?= $d['sutradara'] ?></td>
    <td>Rp <?= number_format($d['harga_tiket'],0,',','.'); $total = $total + ($d['harga_tiket']); ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_film'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $d['id_film'] ?>" onclick="return confirm('Hapus film ini?')" class="link-danger link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Hapus</a>
    </td>
</tr> 
<?php } ?>
        <tr>
            <td colspan="3"><b>Total Harga</b></td>
            <td colspan="2"><b>Rp. <?= number_format($total,0,',','.');?></b></td>
        </tr>
    </table>
   </div>
</body>
</html>