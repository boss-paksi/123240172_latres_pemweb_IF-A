<?php
include "koneksi.php";

$nama_lengkap = $_POST["nama_lengkap"];
$username = $_POST["username"];
$password1 = $_POST["password1"];
$password2 = $_POST["password2"];

if($password1 === $password2) {
    $sql = "INSERT INTO users (username, password, nama_lengkap) VALUES ('$username', '$password1', '$nama_lengkap')";
    $konek->query($sql);
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href = 'login.php';
    </script>";
}else {
    echo "<script>alert('Password tidak sesuai'); window.location.href = 'index.php';</script>";
}
?>