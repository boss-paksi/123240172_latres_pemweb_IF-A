<?php

if(isset($_SESSION['username'])){
    header("location: home.php");
    exit();
}

if(isset($_POST['login'])){
    include 'koneksi.php';

    $username = $_POST['username'];
    $password1 = $_POST['password1'];

    $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    $stmt = $konek->prepare($sql);
    $stmt->bind_param("ss", $username, $password1);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        header("location: home.php");
        exit();
    } else {
        echo "<script>alert('Username atau password salah!'); window.location.href = 'login.php';</script>";
    }
}
?>