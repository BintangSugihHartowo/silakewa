<?php
// Wajib di awal untuk mengatasi masalah redirect (header already sent)
ob_start(); 

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// PASTIKAN ../config.php tidak memiliki output atau error fatal
include '../config.php';

if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Jakarta');

// Ambil Nomor HP dari URL (Dikirim dari lupa_password.php)
$telpon = isset($_GET['telpon']) ? mysqli_real_escape_string($db, $_GET['telpon']) : '';

$judul = "Reset Password"; 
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
        // SIMPAN PESAN DI SESSION
        // Ini yang akan muncul di pop-up alert
        $_SESSION['success_message'] = "Kode OTP baru berhasil dikirim ulang! Kode Anda: $new_otp"; 
        $_SESSION['show_alert'] = true; // Flag untuk menampilkan alert
        
        // REDIRECT
        header("Location: otp_lupa_password.php?telpon=$telpon");
        exit;
    } else {
        $error = "Gagal mengirim ulang kode: " . mysqli_error($db);
    }
}
// ==========================================================


// ==========================================================
// *** PROSES VERIFIKASI OTP (LUPA SANDI) ***
// ==========================================================
if (isset($_POST['verifikasi'])) {

    $input_otp = mysqli_real_escape_string($db, $_POST['otp_field_full']);
    $telpon_post = mysqli_real_escape_string($db, $_POST['telpon_hidden']);

    // 1. CEK KODE OTP DI DATABASE
    $query = "SELECT id_user FROM users
              WHERE no_hp='$telpon_post'
              AND otp_code='$input_otp'
              AND otp_expiry > NOW()"; 

    $result = mysqli_query($db, $query);

    if (mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        $id_user = $user_data['id_user'];
        
        // 2. OTP BENAR -> HAPUS OTP (Bersihkan kolom OTP di DB)
        mysqli_query($db, "UPDATE users SET otp_code=NULL, otp_expiry=NULL WHERE id_user='$id_user'");

        // 3. LOGIKA RESET SANDI
        
        // Set Sesi Otorisasi untuk Reset Sandi
        $_SESSION['password_reset_allowed'] = $id_user; 
        $_SESSION['success_message'] = 'OTP Benar! Silakan buat sandi baru.';
        
        // Redirect ke form reset sandi
        header("Location: reset_password.php");
        exit;
        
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
        .success-message-otp { 
            color: green; 
            background: #eeffee; 
            padding: 10px; 
            border-radius: 5px; 
            text-align:center; 
            width: 80%; 
            margin-bottom: 15px; 
        }
        .error-message-otp {
            color: #990000; 
            background: #ffcccc; 
            padding: 10px; 
            border-radius: 5px; 
            text-align:center; 
            width: 80%;
            margin-bottom: 15px;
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
            
            <?php 
            // TAMPILKAN PESAN SUKSES DARI HALAMAN SEBELUMNYA
            // *** TIDAK ADA UNSET DI BLOK INI LAGI ***
            if (isset($_SESSION['success_message'])) { 
                echo '<p class="success-message-otp">
                      ' . htmlspecialchars($_SESSION['success_message']) . 
                      '</p>';
            }
            ?>
            
            <p style="color: #666; margin-bottom: 30px;">
                Periksa WhatsApp atau SMS anda dan masukkan kode OTP untuk <b><?php echo $judul; ?></b> ke nomor 
                <b><?php echo htmlspecialchars($telpon); ?></b>
            </p>

            <?php if(isset($error) && !empty($error)) { ?>
                <p class="error-message-otp">
                    <?php echo $error; ?>
                </p>
            <?php } ?>
            
            <form method="POST" style="width: 100%; max-width: 300px;">
                
                <input type="hidden" name="telpon_hidden" value="<?php echo htmlspecialchars($telpon); ?>">
                <div class="form-group">
                    <input type="text" name="otp_field_full" placeholder="______" maxlength="6" 
                            required 
                            autofocus 
                            inputmode="numeric"
                            pattern="[0-9]{6}">
                </div>

                <button type="submit" name="verifikasi" class="btn-verifikasi">Verifikasi</button>
            </form>
            <div style="margin-top:20px; text-align:center;">
                <a href="otp_lupa_password.php?telpon=<?php echo htmlspecialchars($telpon); ?>&action=resend" 
                   style="color: #4A90E2; font-size: 0.9rem; text-decoration: none;">
                   Kirim Ulang Kode
                </a>
            </div>
            
        </div>
        
        <div class="otp-image">
            <img src="../assets/img/kantordesa.png" alt="Gambar Latar Belakang Desa">
        </div>
    </div>

    <?php 
    // ALERT POP-UP JIKA ADA FLAG show_alert
    if (isset($_SESSION['show_alert'])) { 
    ?>
    <script>
        // Memastikan pesan alert mengambil dari $_SESSION['success_message'] yang sudah berisi kode OTP
        alert('<?php echo addslashes($_SESSION['success_message'] ?? 'Kode OTP telah dikirim ulang!'); ?>'); 
    </script>
    <?php 
        unset($_SESSION['show_alert']);
        // *** HAPUS SUCCESS MESSAGE DISINI, SETELAH ALERT TAMPIL ***
        unset($_SESSION['success_message']); 
    } 
    ?>

</body>
</html>