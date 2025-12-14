<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Laporan Terbaru</title>
    <link rel="stylesheet" href="../../assets/css/laporan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <header>
        <h1><a href="../index.php" class="back-button">
            <i class="fas fa-arrow-left" style="color: #000;"></i>
        </a> Laporan Terbaru</h1>
    </header>

    <form action="proses_tambah_laporan.php" 
          method="POST" 
          enctype="multipart/form-data" 
          class="laporan-form">

        <div class="form-group">
            <label for="nama">Keluhan</label>
            <input type="text" id="keluhan" name="keluhan" placeholder="Jalan, lampu taman, balap liar" required>
        </div>

        <div class="form-group">
            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" 
                   placeholder="Contoh: jln.terus rt01rw04 depan masjid al jamiyah" required>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Keluhan</label>
            <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi keluhan" rows="6" required></textarea>
        </div>

        <div class="form-group">
            <label for="foto">Kirim Foto</label>
            <input type="file" id="foto" name="foto" accept="image/*">
        </div>

        <button type="submit" class="btn btn-submit">Kirim</button>
    </form>
</body>
</html>
