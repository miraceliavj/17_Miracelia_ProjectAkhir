<?php
include 'koneksi.php';
$Beasiswa=$_POST['Beasiswa'];
$Penyelenggara=$_POST['Penyelenggara'];
$Dokumen_Pendukung=$_POST['Dokumen_Pendukung'];
$Periode=$_POST['Periode'];
$Negara=$_POST['Negara'];
$Besar_beasiswa=$_POST['Besar_beasiswa'];

mysqli_query($koneksi, "insert into beasiswa(Beasiswa,Penyelenggara,Dokumen_Pendukung,Periode,Negara,Besar_beasiswa) values('$Beasiswa', '$Penyelenggara', '$Dokumen_Pendukung','$Periode','$Negara','$Besar_beasiswa')");

header("location:index.php");
?>