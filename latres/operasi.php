<?php 
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $sutradara = $_POST['sutradara'];
    $harga = $_POST['harga'];
    
    $sql = "INSERT INTO film (judul_film, sutradara, harga_tiket) VALUES ('$judul','$sutradara','$harga')";
    mysqli_query($konek, $sql);
    
    header('location: home.php');
    exit;
    }



if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $sutradara = $_POST['sutradara'];
    $harga = $_POST['harga'];
    
    $sql = "UPDATE film SET judul_film='$judul', sutradara='$sutradara', harga_tiket='$harga' WHERE id_film='$id'";
    mysqli_query($konek, $sql);
    
    header('location: home.php');
    exit;
    }





?>