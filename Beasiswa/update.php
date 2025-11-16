<?php
include 'koneksi.php';

$No = $_GET['id'];


$query = "SELECT * FROM beasiswa WHERE No='$No'";
$result = mysqli_query($koneksi, $query);
$d = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Beasiswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-100">

    <div class="form-container">
        <h3 class="title-h3">EDIT DATA BEASISWA</h3>
        <p class="subtitle-p">Perbarui detail beasiswa di bawah ini.</p>

        <form method="post" action="ubah.php">
            <input type="hidden" name="No" value="<?php echo $d['No']; ?>">

            <div class="form-group">
                <label for="Beasiswa" class="form-label">Nama Beasiswa</label>
                <input type="text" id="Beasiswa" name="Beasiswa" value="<?php echo $d['Beasiswa']; ?>">
            </div>

            <div class="form-group">
                <label for="Penyelenggara" class="form-label">Penyelenggara</label>
                <input type="text" id="Penyelenggara" name="Penyelenggara" value="<?php echo $d['Penyelenggara']; ?>">
            </div>

            <div class="form-group">
                <label for="Dokumen_Pendukung" class="form-label">Dokumen Pendukung</label>
                <input type="text" id="Dokumen_Pendukung" name="Dokumen_Pendukung" value="<?php echo $d['Dokumen_Pendukung']; ?>">
            </div>

            <div class="form-group">
                <label for="Periode" class="form-label">Tanggal Tutup Pendaftaran</label>
                <input type="date" id="Periode" name="Periode"value="<?php echo $d['Periode']; ?>">
            </div>

            <div class="form-group">
                <label for="Negara" class="form-label">Negara Tujuan/Domisili</label>
                <input type="text" id="Negara" name="Negara" value="<?php echo $d['Negara']; ?>">
            </div>

            <div class="form-group">
                <label for="Besar_beasiswa" class="form-label">Besar Beasiswa (0-100% dari biaya)</label>
                <input type="number" id="Besar_beasiswa" name="Besar_beasiswa" value="<?php echo $d['Besar_beasiswa']; ?>">
            </div>

            <div style="margin-top: 1rem;">
                <button type="submit" class="submit-button">SIMPAN PERUBAHAN</button>
            </div>
        </form>

        <a href="index.php" class="btn-back">&#8592; Kembali ke Daftar Data</a>
    </div>
</body>
</html>
