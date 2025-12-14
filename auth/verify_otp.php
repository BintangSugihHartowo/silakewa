<?php
// Wajib diletakkan di baris paling atas untuk mengatasi masalah redirect (header already sent)
ob_start(); 

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
// PATH DARI AUTH/ KE CONFIG.PHP ADALAH ../config.php
include '../config.php';

// Cek koneksi
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Jakarta');

// Ambil Data dari URL
$telpon = isset($_GET['telpon']) ? mysqli_real_escape_string($db, $_GET['telpon']) : '';
// Tipe hanya boleh 'register' atau 'lupa_password'
$type   = (isset($_GET['type']) && ($_GET['type'] == 'lupa_password' || $_GET['type'] == 'register')) ? $_GET['type'] : 'register'; 

$judul = ($type == 'lupa_password') ? "Reset Password" : "Verifikasi Akun Baru";
$error = '';

// ==========================================================
// *** LOGIKA KIRIM ULANG (RESEND OTP) ***
// ==========================================================
if (isset($_GET['action']) && $_GET['action'] == 'resend' && !empty($telpon)) {

    $new_otp = rand(100000, 999999);
    $new_expiry = date('Y-m-d H:i:s', strtotime('+10 minutes')); 

    $resend_query = "UPDATE users
                     SET otp_code='$new_otp', otp_expiry='$new_expiry'
                     WHERE no_hp='$telpon'";

    if (mysqli_query($db, $resend_query)) {
        // Redirect dengan alert
        echo "<script>
            alert('Kode OTP baru ($new_otp) telah dikirim ulang untuk tipe: $type. Silakan cek.');
            window.location.href='verify_otp.php?telpon=$telpon&type=$type';
        </script>";
        exit;
    } else {
        $error = "Gagal mengirim ulang kode: " . mysqli_error($db);
    }
}
// ==========================================================


// ==========================================================
// *** PROSES VERIFIKASI OTP ***
if (isset($_POST['verifikasi'])) {

    $input_otp = mysqli_real_escape_string($db, $_POST['otp_field_full']);
    $telpon_post = mysqli_real_escape_string($db, $_POST['telpon_hidden']);
    $type_post   = $_POST['type_hidden'];

    // 1. CEK KODE OTP DI DATABASE
    // Mengambil id_user dan status is_verified (karena kolom sudah ada)
    $query = "SELECT id_user, is_verified FROM users
              WHERE no_hp='$telpon_post'
              AND otp_code='$input_otp'
              AND otp_expiry > NOW()"; 

    $result = mysqli_query($db, $query);

    if (mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        $id_user = $user_data['id_user'];
        $is_verified_old = $user_data['is_verified']; // Status verifikasi lama
        
        // 2. OTP BENAR -> HAPUS OTP (Bersihkan kolom OTP di DB)
        // Gunakan id_user untuk keamanan
        mysqli_query($db, "UPDATE users SET otp_code=NULL, otp_expiry=NULL WHERE id_user='$id_user'");

        // 3. LOGIKA BERDASARKAN TIPE
        if ($type_post == 'lupa_password') {
            
            // LOGIKA KHUSUS RESET PASSWORD
            $_SESSION['password_reset_allowed'] = $id_user; 
            $_SESSION['success_message'] = 'OTP Benar! Silakan buat sandi baru.';
            
            header("Location: reset_password.php");
            exit;

        } elseif ($type_post == 'register') {
            
            // LOGIKA KHUSUS VERIFIKASI AKUN BARU
            
            // Lakukan Update status verifikasi HANYA jika status sebelumnya 0
            if ($is_verified_old == 0) {
                // Update is_verified = 1 (Kolom ini sudah dipastikan ada)
                $update_verify_result = mysqli_query($db, "UPDATE users SET is_verified = 1 WHERE id_user='$id_user'");
                
                if (!$update_verify_result) {
                    $error = "Verifikasi Gagal: " . mysqli_error($db);
                    // Jika ada error DB di sini, skrip akan menampilkan error dan tidak redirect
                }
            }
            
            // Jika tidak ada error database dari update
            if (!$error) {
                if ($is_verified_old == 0) {
                     $_SESSION['success_message'] = 'Akun berhasil diverifikasi! Silakan masuk.';
                } else {
                     $_SESSION['success_message'] = 'Akun Anda sudah terverifikasi. Silakan masuk.';
                }
                
                // Redirect ke halaman login
                header("Location: ../index.php");
                exit; // Hentikan eksekusi
            }
        }
        
    } else {
        // Jika OTP Salah atau Kadaluarsa
        $error = "Kode OTP salah atau sudah kadaluarsa!";
        $telpon = $telpon_post; 
    }
}
// ==========================================================
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?> - Desa Wakanda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css"> 
    <style>
        /* CSS KHUSUS UNTUK LAYOUT OTP */
        body { font-family: 'Poppins', sans-serif; margin: 0; background: #f9f9f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .otp-container { display: flex; width: 800px; max-width: 90%; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); background-color: white; }
        .otp-content { padding: 40px; flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; }
        .otp-image { flex: 1; overflow: hidden; }
        .otp-image img { width: 100%; height: 100%; object-fit: cover; }
        .btn-verifikasi { width: 100%; padding: 12px; border: none; border-radius: 5px; background-color: #4A90E2; color: white; font-size: 1rem; cursor: pointer; transition: background-color 0.3s; margin-top: 20px; }
        .btn-verifikasi:hover { background-color: #357ABD; }
        .form-group input[type="text"] { 
            letter-spacing: 15px; 
            text-align: center; 
            font-size: 20px; 
            padding: 10px; 
            width: 100%; 
            box-sizing: border-box; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
        }
        @media (max-width: 768px) {
            .otp-container { flex-direction: column; width: 95%; }
            .otp-image { display: none; }
            .otp-content { padding: 30px; }
        }
    </style>
</head>
<body>

    <div class="otp-container">
        
        <div class="otp-content">
            
            <h2 style="font-size: 1.8rem; margin: 30px 0 10px 0;"><?php echo $judul; ?></h2>
            <p style="color: #666; margin-bottom: 30px;">
                Periksa WhatsApp atau SMS anda dan masukkan kode OTP untuk **<?php echo $judul; ?>** ke nomor 
                <b><?php echo htmlspecialchars($telpon); ?></b>
            </p>

            <?php if(isset($error) && !empty($error)) { ?>
                <p style="color: #990000; background: #ffcccc; padding: 10px; border-radius: 5px; text-align:center; width: 80%;">
                    <?php echo $error; ?>
                </p>
            <?php } ?>
            
            <form method="POST" style="width: 100%; max-width: 300px;">
                
                <input type="hidden" name="telpon_hidden" value="<?php echo htmlspecialchars($telpon); ?>">
                <input type="hidden" name="type_hidden" value="<?php echo htmlspecialchars($type); ?>">

                <div class="form-group">
                    <input type="text" name="otp_field_full" placeholder="______" maxlength="6" 
                            required 
                            autofocus 
                            style="letter-spacing: 15px; text-align: center; font-size: 20px; padding: 10px; width: 100%; box-sizing: border-box; border: 1px solid #ddd; border-radius: 5px;">
                </div>

                <button type="submit" name="verifikasi" class="btn-verifikasi">Verifikasi</button>
            </form>
            <div style="margin-top:20px; text-align:center;">
                <a href="verify_otp.php?telpon=<?php echo htmlspecialchars($telpon); ?>&type=<?php echo htmlspecialchars($type); ?>&action=resend" style="color: #4A90E2; font-size: 0.9rem;">Kirim Ulang Kode</a>
            </div>
            
        </div>
        
        <div class="otp-image">
            <img src="../assets/img/kantordesa.png" alt="Gambar Latar Belakang Desa">
        </div>
    </div>
</body>
</html>