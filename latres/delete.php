<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($konek, "DELETE FROM film WHERE id_film='$id'");
header("Location: home.php");
?>
