<?php
session_start();
include '../config.php'; // Pastikan path config benar

// 1. Cek Login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$pesan_sukses = "";
$pesan_error = "";

// 2. LOGIKA PENYIMPANAN DATA (Jika tombol 'simpan' ditekan)
if (isset($_POST['simpan'])) {
    // Ambil data input (Hanya Nama dan No HP sesuai database)
    $nama   = mysqli_real_escape_string($db, $_POST['nama_lengkap']);
    $hp     = mysqli_real_escape_string($db, $_POST['no_hp']);
    
    // Logika Upload Foto
    $query_foto = ""; 
    
    if (!empty($_FILES['foto']['name'])) {
        $foto_nama = $_FILES['foto']['name'];
        $foto_size = $_FILES['foto']['size'];
        $foto_tmp  = $_FILES['foto']['tmp_name'];
        
        $ekstensi_diperbolehkan = ['png', 'jpg', 'jpeg'];
        $x = explode('.', $foto_nama);
        $ekstensi = strtolower(end($x));
        
        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            if ($foto_size < 5048000) { // Max 5MB
                // Rename file agar unik
                $nama_file_baru = $id_user . '_' . time() . '.' . $ekstensi;
                
                // Pastikan folder 'uploads' sudah ada di luar folder ini
                move_uploaded_file($foto_tmp, '../upload/' . $nama_file_baru);
                
                // Sesuaikan nama kolom dengan DB: 'foto_profil'
                $query_foto = ", foto_profil='$nama_file_baru'";
            } else {
                $pesan_error = "Ukuran foto terlalu besar (Max 5MB).";
            }
        } else {
            $pesan_error = "Hanya file JPG/PNG yang diperbolehkan.";
        }
    }

    if (empty($pesan_error)) {
        // Query Update (Disesuaikan dengan kolom DB: nama_lengkap, no_hp, foto_profil)
        // Tidak ada update email/alamat karena tidak ada di tabel
        $sql = "UPDATE users SET 
                nama_lengkap = '$nama',
                no_hp = '$hp'
                $query_foto
                WHERE id_user = '$id_user'";
                
        if (mysqli_query($db, $sql)) {
            // Redirect ke mode view dengan pesan sukses
            header("Location: profiladm.php?status=sukses");
            exit;
        } else {
            $pesan_error = "Gagal menyimpan: " . mysqli_error($db);
        }
    }
}

// 3. AMBIL DATA TERBARU USER
$query = mysqli_query($db, "SELECT * FROM users WHERE id_user='$id_user'");
$data = mysqli_fetch_assoc($query);

// Logika Tampilan Foto
// Jika foto_profil masih "default.jpg" atau kosong, arahkan ke folder assets
// Jika sudah diubah user, arahkan ke folder uploads
$foto_db = $data['foto_profil'];
if ($foto_db == 'default.jpg' || empty($foto_db)) {
    // Pastikan Anda punya file default.jpg di folder assets/img/
    $foto_tampil = "../upload/default.jpg"; 
} else {
    $foto_tampil = "../upload/" . $foto_db;
}

// 4. TENTUKAN MODE (VIEW atau EDIT)
$mode = isset($_GET['mode']) && $_GET['mode'] == 'edit' ? 'edit' : 'view';

// Cek status sukses dari redirect
if (isset($_GET['status']) && $_GET['status'] == 'sukses') {
    $pesan_sukses = "Profil berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Desa Wakanda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        
        .card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 20px; }
        .card-header { background: #4A90E2; padding: 20px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 30px; }
        
        /* Profile View Styles */
        .profile-header { display: flex; align-items: center; gap: 30px; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 30px; }
        .profile-img-container { width: 120px; height: 120px; border-radius: 50%; overflow: hidden; border: 4px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); flex-shrink: 0; background: #eee; }
        .profile-img { width: 100%; height: 100%; object-fit: cover; }
        .role-badge { background: #e3f2fd; color: #1565c0; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; }
        
        /* Grid Data */
        .info-grid { display: grid; grid-template-columns: 1fr; gap: 15px; }
        .info-item { background: #f8f9fa; padding: 15px; border-radius: 10px; display: flex; flex-direction: column; }
        .info-label { font-size: 0.85rem; color: #777; margin-bottom: 5px; }
        .info-value { font-size: 1rem; color: #333; font-weight: 500; }

        /* Form Styles */
        .form-group { margin-bottom: 20px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        .form-control:focus { border-color: #4A90E2; outline: none; }
        
        /* Buttons */
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; border: none; cursor: pointer; font-size: 0.9rem; }
        .btn-edit { background: #FFC107; color: #333; }
        .btn-save { background: #4A90E2; color: white; }
        .btn-cancel { background: #eee; color: #333; }
        .btn-logout { background: #ff4757; color: white; }
        
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        @media (max-width: 600px) {
            .profile-header { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

<div class="container">
    
    <?php if ($pesan_sukses): ?>
        <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
    <?php endif; ?>
    <?php if ($pesan_error): ?>
        <div class="alert alert-error"><?php echo $pesan_error; ?></div>
    <?php endif; ?>

    <div class="card">
        
        <div class="card-header">
    <h3 style="margin:0;">
        <?php echo ($mode == 'edit') ? 'Edit Profil' : 'Profil Saya'; ?>
    </h3>

    <?php if($mode == 'view'): ?>
        <div style="display: flex; gap: 10px;">
            <a href="index.php" class="btn btn-cancel">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <a href="../logout.php" class="btn btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    <?php endif; ?>
</div>

        
        <div class="card-body">

            <?php if ($mode == 'view'): ?>
                
                <div class="profile-header">
                    <div class="profile-img-container">
                        <img src="<?php echo $foto_tampil; ?>" alt="Foto Profil" class="profile-img">
                    </div>
                    <div class="profile-info">
                        <h2 style="margin: 0; margin-bottom: 5px;"><?php echo htmlspecialchars($data['nama_lengkap']); ?></h2>
                        <span class="role-badge"><?php echo htmlspecialchars($data['role']); ?></span>
                        
                        <p style="color: #666; font-size: 0.85rem; margin-top: 5px;">
                            Bergabung: <?php echo date('d M Y', strtotime($data['created_at'])); ?>
                        </p>

                        <div style="margin-top: 15px;">
                            <a href="profiladm.php?mode=edit" class="btn btn-edit">
                                <i class="fas fa-pencil-alt"></i> Edit Profil
                            </a>
                        </div>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">NIK (Nomor Induk)</span>
                        <span class="info-value"><?php echo htmlspecialchars($data['nik']); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Nomor WhatsApp / HP</span>
                        <span class="info-value"><?php echo htmlspecialchars($data['no_hp'] ?? '-'); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status Verifikasi</span>
                        <span class="info-value">
                            <?php echo ($data['is_verified'] == 1) ? '<span style="color:green">Terverifikasi</span>' : '<span style="color:orange">Belum Verifikasi</span>'; ?>
                        </span>
                    </div>
                </div>


            <?php else: ?>

                <form method="POST" enctype="multipart/form-data">
                    
                    <div style="text-align: center; margin-bottom: 20px;">
                        <div class="profile-img-container" style="margin: 0 auto 10px auto;">
                            <img src="<?php echo $foto_tampil; ?>" class="profile-img">
                        </div>
                        <label style="cursor: pointer; color: #4A90E2; font-weight: 600;">
                            <i class="fas fa-camera"></i> Ganti Foto Profil
                            <input type="file" name="foto" style="display: none;" accept="image/*">
                        </label>
                    </div>

                    <div class="form-group">
                        <label class="info-label">NIK (Tidak bisa diubah)</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($data['nik']); ?>" disabled style="background: #f0f0f0;">
                    </div>

                    <div class="form-group">
                        <label class="info-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="info-label">Nomor WhatsApp / HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?php echo htmlspecialchars($data['no_hp']); ?>" required>
                    </div>

                    <div style="display: flex; gap: 10px; margin-top: 30px;">
                        <a href="profiladm.php" class="btn btn-cancel" style="flex: 1; justify-content: center;">Batal</a>
                        
                        <button type="submit" name="simpan" class="btn btn-save" style="flex: 1; justify-content: center;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>

            <?php endif; ?>
            </div>
    </div>
</div>

</body>
</html>