<?php
include 'koneksi.php';
$id = $_GET['id'];
$sql = "SELECT * FROM film WHERE id_film = $id";
$result = mysqli_query($konek, $sql);
$data = mysqli_fetch_assoc($result); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class = "header">
    <div class="container ms-4">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-name">Edit Film</h1>
                <span>Perbarui Informasi Film</span>
            </div>
        </div>
    </div>
   </div>

   <div class="container ms-4 mt-4"> 
    <form action="operasi.php" method="post">
        <input type="hidden" name="id" value="<?= $data['id_film'] ?>"> 
        <label for="judul" class="form-label">Judul Film</label><br>
        <input type="text" name="judul" class="form-control" value="<?= $data['judul_film'] ?>" required><br>
        <label for="sutradara" class="form-label">Sutradara</label><br>
        <input type="text" name="sutradara" class="form-control" value="<?= $data['sutradara'] ?>" required><br>
        <label for="harga" class="form-label">Harga Tiket</label><br>
        <input type="number" name="harga" class="form-control" value="<?= $data['harga_tiket'] ?>" required><br>
        <button type="submit" name="update" class="btn btn-success">Update</button>
         <a href="home.php"><button type="button" class="btn btn-secondary">Kembali</button></a>
    </form>
   </div>
</body>
</html>