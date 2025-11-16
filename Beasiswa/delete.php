<?php
include 'koneksi.php';

$No = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM beasiswa WHERE No='$No'");

header("location:index.php");
?>