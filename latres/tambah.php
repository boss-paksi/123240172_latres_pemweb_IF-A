<?php 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class = "header">
    <div class="container ms-4">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-name">Tambah Film</h1>
                <span>Isi form untuk menambahkan film</span>
            </div>
        </div>
    </div>
   </div>

   <div class="container ms-4 mt-4">
    <form action="operasi.php" method ="post">
        <label for="judul" class="form-label">Judul Film</label><br>
        <input type="text" name="judul" class="form-control" required><br>
        <label for="sutradara" class="form-label">Sutradara</label><br>
        <input type="text" name="sutradara" class="form-control" required><br>
        <label for="harga" class="form-label">Harga Tiket</label><br>
        <input type="number" name="harga" class="form-control" required><br>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="home.php"><button type="button" class="btn btn-secondary">Kembali</button></a>
    </form>
   </div>
</body>
</html>