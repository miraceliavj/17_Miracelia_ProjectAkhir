<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Beasiswa - Tambah Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h3 class="title-h3">TAMBAH DATA BEASISWA</h3>
        <p class="subtitle-p">Silakan isi detail beasiswa di bawah ini.</p>
        <form method="POST" action="tambah_aksi.php">
            <div class="form-group">
                <label for="Beasiswa" class="form-label">Nama Beasiswa</label>
                <input type="text" id="Beasiswa" name="Beasiswa" required
                       class="form-input"
                       placeholder="Contoh: Beasiswa Unggulan">
            </div>
            <div class="form-group">
                <label for="Penyelenggara" class="form-label">Penyelenggara</label>
                <input type="text" id="Penyelenggara" name="Penyelenggara" required
                       class="form-input"
                       placeholder="Contoh: Kemendikbud Ristek">
            </div>
            <div class="form-group">
                <label for="Dokumen_Pendukung" class="form-label">Dokumen Pendukung (Cukup sebutkan yang utama)</label>
                <input type="text" id="Dokumen_Pendukung" name="Dokumen_Pendukung"
                       class="form-input"
                       placeholder="Contoh: KTP, Ijazah, LoA">
            </div>
            <div class="form-group">
                <label for="Periode" class="form-label">Tanggal Tutup Pendaftaran</label>
                <input type="date" id="Periode" name="Periode" required
                       class="form-input">
            </div>
            <div class="form-group">
                <label for="Negara" class="form-label">Negara Tujuan/Domisili</label>
                <input type="text" id="Negara" name="Negara" required
                       class="form-input"
                       placeholder="Contoh: Indonesia atau Amerika Serikat">
            </div>
            <div class="form-group">
                <label for="Besar_beasiswa" class="form-label">Besar Beasiswa (0-100% dari biaya)</label>
                <input type="number" id="Besar_beasiswa" name="Besar_beasiswa" required min="0" max="100"
                       class="form-input"
                       placeholder="0 - 100">
            </div>
            <div style="margin-top: 1rem;">
                <button type="submit" id="simpanButton" class="submit-button">
                    Simpan Data Beasiswa
                </button>
            </div>
        </form>
        
    </div>
    
</body>
</html>