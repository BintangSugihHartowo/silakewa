<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// PATH KE CONFIG.PHP SUDAH BENAR (file di root)
include 'config.php'; 

if (!$db) {
    $_SESSION['error'] = "Koneksi database gagal.";
    header("Location: daftar.php");
    exit;
}

if (isset($_POST['daftar'])) {
    
    // 1. Ambil dan bersihkan data
    $nik = mysqli_real_escape_string($db, $_POST['nik']);
    $no_hp = mysqli_real_escape_string($db, $_POST['notlp']); // Mengambil dari 'notlp' form
    $name = mysqli_real_escape_string($db, $_POST['name']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    // 2. Validasi Sandi
    if ($password !== $konfirmasi_password) {
        $_SESSION['error'] = "Konfirmasi sandi tidak cocok!";
        header("Location: daftar.php");
        exit;
    }
    
    // 3. Cek Duplikasi (tabel 'user' di DB Anda)
    $check_query = mysqli_query($db, "SELECT id_user FROM user WHERE nik='$nik' OR no_hp='$no_hp'");
    if (mysqli_num_rows($check_query) > 0) {
        $_SESSION['error'] = "NIK atau Nomor Telepon sudah terdaftar!";
        header("Location: daftar.php");
        exit;
    }

    // 4. Hash Sandi
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // 5. Generate OTP & Masa Kadaluarsa
    $otp_code = rand(100000, 999999); 
    // Menggunakan kolom 'otp_expiry' (TIMESTAMP/DATETIME) dari DB Anda
    $otp_expiry = date('Y-m-d H:i:s', time() + 300); // Kadaluarsa dalam 5 menit
    
    // 6. Insert ke Database (Menggunakan nama kolom DB Anda: id_user, nama_lengkap, no_hp, otp_expiry)
    $insert_query = "INSERT INTO user (nik, nama_lengkap, password, no_hp, otp_code, otp_expiry, role, foto_profil) 
                     VALUES ('$nik', '$name', '$hashed_password', '$no_hp', '$otp_code', '$otp_expiry', 'warga', 'default.jpg')"; 
                     // diasumsikan foto_profil dan role juga di-insert

    if (mysqli_query($db, $insert_query)) {
        
        $user_id = mysqli_insert_id($db); 
        
        // Simpan data penting untuk proses verifikasi di otp.php
        $_SESSION['user_id_for_otp'] = $user_id;
        $_SESSION['phone_number_for_otp'] = $no_hp; 
        
        // Simpan untuk debug/tampilan di otp.php (Kode yang harus dimasukkan)
        $_SESSION['otp_code_debug'] = $otp_code; 

        // REDIRECT KE HALAMAN OTP
        header("Location: otp.php");
        exit;
        
    } else {
        $_SESSION['error'] = "Pendaftaran gagal. Error DB: " . mysqli_error($db);
        header("Location: daftar.php");
        exit;
    }

} else {
    header("Location: daftar.php");
    exit;
}
?>