<?php

include 'koneksi.php';
$No = $_POST['No'];
$Beasiswa = $_POST['Beasiswa'];
$Penyelenggara = $_POST['Penyelenggara'];
$Dokumen_Pendukung = $_POST['Dokumen_Pendukung'];
$Periode = $_POST['Periode'];
$Negara = $_POST['Negara'];
$Besar_beasiswa = $_POST['Besar_beasiswa']; 

$query = "UPDATE beasiswa SET Beasiswa='$Beasiswa',
    Penyelenggara='$Penyelenggara',
    Dokumen_Pendukung='$Dokumen_Pendukung', 
    Periode='$Periode', 
    Negara='$Negara',
    Besar_beasiswa='$Besar_beasiswa' 
    WHERE No='$No'"; 

if (mysqli_query($koneksi, $query)) {
    header("location:index.php");
    exit(); 
} else {
    die("Update Gagal. MySQL Error: " . mysqli_error($koneksi) . "<br>Query: " . $query);
}
?>