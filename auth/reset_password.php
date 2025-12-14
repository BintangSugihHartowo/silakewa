<?php
session_start();
include '../config.php'; 

$is_verified = false;
$error_message = "";
$user_id = 0;

// --- STEP 1: VERIFIKASI OTP (Dipanggil dari form di verify_otp.php) ---
if (isset($_POST['verifikasi']) && isset($_POST['user_id'])) {
    
    $user_id = mysqli_real_escape_string($db, $_POST['user_id']);
    $otp_input = mysqli_real_escape_string($db, $_POST['otp']);

    // Query untuk cek OTP, expiry, dan ambil data user (FROM users, WHERE id_user)
    $cek_query = "SELECT otp_code, otp_expiry FROM users WHERE id_user='$user_id'";
    $cek_result = mysqli_query($db, $cek_query);
    $user = mysqli_fetch_assoc($cek_result);

    // 1. Cek User dan Otp Code
    if (!$user || $user['otp_code'] === NULL) {
        $_SESSION['error_lupapw'] = 'Link/Kode tidak valid atau sudah digunakan.';
        header("Location: lupa_password.php");
        exit;
    }
    
    // 2. Cek Kadaluarsa
    if (strtotime($user['otp_expiry']) < time()) { 
        $_SESSION['error_otp_reset'] = 'Kode OTP telah kadaluarsa. Silakan kirim ulang kode.';
        header("Location: verify_otp.php");
        exit;
    }
    
    // 3. Cek Kode
    if ($otp_input != $user['otp_code']) {
        $_SESSION['error_otp_reset'] = 'Kode OTP yang Anda masukkan salah!';
        header("Location: verify_otp.php");
        exit;
    }

    // OTP Benar: Berikan otorisasi
    $is_verified = true;
    $_SESSION['password_reset_allowed'] = $user_id; // Otorisasi untuk reset
    
    // Redirect ke halaman yang sama untuk membersihkan POST dan menampilkan form reset
    header("Location: reset_password.php");
    exit;
} 

// --- STEP 2: PROSES RESET SANDI (Dipanggil dari form di halaman ini sendiri) ---
elseif (isset($_POST['reset']) && isset($_SESSION['password_reset_allowed'])) {
    
    $user_id = $_SESSION['password_reset_allowed']; // Ambil ID dari sesi otorisasi

    // Logika validasi dan update sandi
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if ($password_baru !== $konfirmasi_password) {
        $error_message = 'Sandi baru dan konfirmasi sandi tidak cocok.';
    } elseif (strlen($password_baru) < 6) {
        $error_message = 'Sandi minimal 6 karakter.';
    } else {
        $hashed_new_password = password_hash($password_baru, PASSWORD_DEFAULT);
        
        // Update Sandi di Database (UPDATE users, Hapus kolom OTP)
        $update_pw_query = "UPDATE users SET password='$hashed_new_password', otp_code=NULL, otp_expiry=NULL WHERE id_user='$user_id'";
        
        if (mysqli_query($db, $update_pw_query)) {
            // Berhasil Reset! Bersihkan semua sesi reset
            unset($_SESSION['password_reset_allowed']);
            unset($_SESSION['reset_user_id']); 
            unset($_SESSION['reset_phone_number']); 
            unset($_SESSION['reset_otp_debug']); 

            $_SESSION['success_message'] = 'Sandi Anda berhasil diubah! Silakan login.';
            header("Location: ../index.php"); 
            exit;
        } else {
            $error_message = 'Gagal menyimpan sandi baru ke database.';
        }
    }
    $is_verified = true; // Pertahankan form reset tampil jika ada error validasi
} 

// --- STEP 3: CEK OTORISASI (Akses Langsung) ---
elseif (isset($_SESSION['password_reset_allowed'])) {
    $user_id = $_SESSION['password_reset_allowed'];
    $is_verified = true;
} else {
    // Jika tidak ada POST verifikasi dan tidak ada sesi otorisasi
    header("Location: lupa_password.php");
    exit;
}
?>

<!DOCTYPE html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Reset Sandi - Desa Wakanda</title>
    <link rel="stylesheet" href="../assets/css/style.css"> 
</head>
<body>
    <div class="split">
        <div class="col-left">
            <div class="form-card">
                <div class="h1">Buat Sandi Baru</div>

                <?php if ($error_message): ?>
                    <div class="error-message"><?= htmlspecialchars($error_message) ?></div>
                <?php endif; ?>

                <?php if ($is_verified): ?>
                    <form action="reset_password.php" method="POST">
                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($user_id) ?>">

                        <div class="field">
                            <label>Sandi Baru</label>
                            <input class="input" type="password" name="password_baru" required />
                        </div>
                        <div class="field">
                            <label>Konfirmasi Sandi Baru</label>
                            <input class="input" type="password" name="konfirmasi_password" required />
                        </div>

                        <button class="btn" type="submit" name="reset">UBAH SANDI</button>
                    </form>
                <?php else: ?>
                    <p>Verifikasi OTP gagal. Silakan coba lagi.</p>
                    <p><a href="verify_otp.php">Ulangi Verifikasi OTP</a></p>
                <?php endif; ?>
                
                <p style="margin-top: 20px;"><a href="../index.php">Batal & Kembali ke Login</a></p>
            </div>
        </div>
        <div class="col-right">
            <img class="hero-img" src="../assets/img/kantordesa.jpg" alt="gambar desa wakanda">
        </div>
    </div>
</body>
</html>