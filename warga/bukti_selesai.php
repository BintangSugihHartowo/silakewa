<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Laporan Terbaru</title>
    <link rel="stylesheet" href="../assets/css/bukti_selesai.css">
</head>
<body>
    <header>
        <h1>Bukti Selesai</h1>
    </header>

    <form action="#" method="POST" class="laporan-form">
        <div class="form-group">
            <label for="nama">Nama anda</label>
            <input type="text" id="nama" name="nama" placeholder="Nama" required>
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

        <div class="form-group-foto">
            <label>Kirim foto</label>
            <button type="button" class="btn btn-camera">
                <span class="icon-camera">📷</span> Kirim foto 
            </button>
        </div>

        <button type="submit" class="btn btn-submit">
            Selesai
        </button>
    </form>
</body>
</html>