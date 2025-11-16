<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css">
</head>
<body class="min-h-screen flex items-center justify-center p-4">

<div class="container mt-4">
    <a href="tambah.php" class="btn btn-primary mb-3">+ TAMBAH DATA WEBSITE</a>
    <br>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Beasiswa</th> 
                <th>Penyelenggara</th>
                <th>Dokumen_Pendukung</th>
                <th>Periode</th>
                <th>Negara</th>
                <th>Besar_beasiswa(%)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            include 'koneksi.php';
            
            $no = 1;
            
           
            $query = "SELECT * FROM beasiswa";
            $query_result = mysqli_query($koneksi, $query);

            
            if (!$query_result) {
                die("Query Gagal: " . mysqli_error($koneksi));
            }
            while($d = mysqli_fetch_array($query_result)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['Beasiswa']; ?></td>
                <td><?php echo $d['Penyelenggara']; ?></td>
                <td><?php echo $d['Dokumen_Pendukung']; ?></td>
                <td><?php echo $d['Periode']; ?></td>
                <td><?php echo $d['Negara']; ?></td>
                <td>
                    <?php 
                        echo isset($d['Besar_beasiswa']) ? $d['Besar_beasiswa'] : 'N/A'; 
                    ?>
                </td>
                
                <td>
                    <a href="update.php?id=<?php echo $d['No']; ?>" class="btn btn-sm btn-warning">UPDATE</a>
                    <a href="delete.php?id=<?php echo $d['No']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">DELETE</a>
                </td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</div>
<br>
<div class="container mt-4">
    <a href="homepage.html" class="btn btn-primary mb-3">Kembali ke Home</a>
   

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>