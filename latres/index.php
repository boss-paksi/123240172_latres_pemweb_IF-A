<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="tampilan.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="regist">
             <div class="row">
                  <div class="col">
                      <img src="film.jpg" alt="foto_film" style="height: 700px;">
            </div>
            
            <div class="col">
            <div class="form mt-5">
                <h2>Register</h2>
                <p>Isi semua data dengan benar</p>
                <form action="proses_register.php" method="post">
                    <label for="nama" class="form-lebel">Nama Lengkap</label><br>
                    <input type="text" name="nama_lengkap" class="form-control" required><br>
                    <label for="username" class="form-lebel">Username</label><br>
                    <input type="text" name="username" class="form-control" required><br>
                    <label for="password1" class="form-lebel">Password</label><br>
                    <input type="password" name="password1" class="form-control" required><br>
                    <label for="password2" class="form-lebel">Konfirmasi Password</label><br>
                    <input type="password" name="password2" class="form-control" required><br>
                    <button type="submit" name="register" class="btn btn-success">Register</button>
                </form>
                <p>Sudah punya akun ? <a href="login.php">Login di sini</a></p>
                </div>
             </div>
        </div>
    </div>
</body>
</html>