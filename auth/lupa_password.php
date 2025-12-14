<?php
// Wajib diletakkan di baris paling atas
ob_start(); // Mengatasi header already sent
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// --- PERBAIKAN PENTING: SET TIMEZONE ---
// Ini agar waktu server sesuai dengan Waktu Indonesia Barat
// Masalah "cepat kadaluarsa" terjadi karena baris ini sebelumnya tidak ada
date_default_timezone_set('Asia/Jakarta'); 
// ---------------------------------------

// PATH KE CONFIG.PHP
include '../config.php'; 

if (!$db) {
    die("Koneksi database gagal.");
}

// --- LOGIKA PHP (PROSES) ---
if (isset($_POST['kirim_otp'])) {
    
    // MENGAMBIL INPUT NIK
    $nik_input = mysqli_real_escape_string($db, $_POST['nik']); 

    // Cek apakah NIK terdaftar dan ambil NO_HP
    $check_query = mysqli_query($db, "SELECT id_user, no_hp FROM users WHERE nik='$nik_input'");
    
    if (mysqli_num_rows($check_query) == 0) {
        $_SESSION['error_lupapw'] = "Nomor NIK tidak terdaftar atau tidak valid.";
        header("Location: lupa_password.php");
        exit;
    }
    
    $user_data = mysqli_fetch_assoc($check_query);
    $user_id = $user_data['id_user'];
    $user_no_hp = $user_data['no_hp']; // Ambil NO_HP dari DB

    // Validasi No HP
    if (empty($user_no_hp)) {
         $_SESSION['error_lupapw'] = "Akun terdaftar, tetapi tidak memiliki Nomor HP. Reset sandi gagal.";
         header("Location: lupa_password.php");
         exit;
    }
    
    // Generate OTP Baru & Masa Kadaluarsa
    $otp_code = rand(100000, 999999); 
    
    // Karena timezone sudah diset Asia/Jakarta, perhitungan +10 menit ini sekarang akurat
    $otp_expiry = date('Y-m-d H:i:s', time() + 600); 

    // Update Database dengan OTP baru
    $update_query = "UPDATE users SET otp_code='$otp_code', otp_expiry='$otp_expiry' WHERE id_user='$user_id'";
    
    if (mysqli_query($db, $update_query)) {
        
        // Simpan ID User di sesi
        $_SESSION['reset_user_id'] = $user_id;
        
        // SIMPAN KODE OTP UNTUK DITAMPILKAN DI POP-UP ALERT
        $_SESSION['otp_code'] = $otp_code;
        $_SESSION['success_message'] = "Kode OTP berhasil dibuat dan dikirimkan ke nomor {$user_no_hp}. Kode OTP Anda: {$otp_code}";
        $_SESSION['show_alert'] = true;

        // REDIRECT ke halaman OTP
        $redirect_url = "otp_lupa_password.php?telpon=" . urlencode($user_no_hp);
        header("Location: " . $redirect_url);
        exit;
        
    } else {
        $_SESSION['error_lupapw'] = "Gagal membuat OTP. Error DB: " . mysqli_error($db);
        header("Location: lupa_password.php");
        exit;
    }
}
// --- AKHIR LOGIKA PHP ---
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Lupa Sandi - Desa Wakanda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Gaya CSS */
        body { 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            background: #f9f9f9; 
        }
        .split { 
            display: flex; 
            min-height: 100vh; 
        }
        .col-left { 
            flex: 1; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            background-color: #fff; 
        }
        .col-right { 
            flex: 1; 
            overflow: hidden; 
        }
        .col-right img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
        }
        .form-card { 
            width: 80%; 
            max-width: 400px; 
            padding: 40px; 
            text-align: center; 
        }
        .form-card h2 {
            color: #333;
            margin-bottom: 10px;
        }
        .lead {
            color: #666;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }
        .field { 
            margin-bottom: 20px; 
            text-align: left;
        }
        .field label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            box-sizing: border-box; 
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .input:focus {
            outline: none;
            border-color: #4A90E2;
        }
        .btn { 
            width: 100%; 
            padding: 12px; 
            border: none; 
            border-radius: 5px; 
            background-color: #4A90E2; 
            color: white; 
            font-size: 1rem; 
            font-weight: 600;
            cursor: pointer; 
            transition: background-color 0.3s; 
        }
        .btn:hover { 
            background-color: #357ABD; 
        }
        .error-message { 
            color: #d32f2f; 
            background: #ffebee; 
            padding: 12px; 
            border-radius: 5px; 
            margin-bottom: 20px;
            border-left: 4px solid #d32f2f;
        }
        .back-link {
            margin-top: 20px;
            font-size: 0.9rem;
        }
        .back-link a {
            color: #4A90E2;
            text-decoration: none;
            transition: color 0.3s;
        }
        .back-link a:hover {
            color: #357ABD;
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .split { 
                flex-direction: column; 
            }
            .col-right { 
                display: none; 
            }
            .form-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="split">
        <div class="col-left">
            <div class="form-card">
                <h2>Lupa Sandi?</h2>
                <div class="lead">Harap masukkan NIK Anda untuk mereset sandi.</div>

                <?php 
                if (isset($_SESSION['error_lupapw'])) {
                    echo '<div class="error-message">' . htmlspecialchars($_SESSION['error_lupapw']) . '</div>';
                    unset($_SESSION['error_lupapw']);
                }
                ?>

                <form action="lupa_password.php" method="POST">
                    <div class="field">
                        <label for="nik">NIK (Nomor Induk Kependudukan)</label>
                        <input class="input" 
                               type="text" 
                               id="nik"
                               name="nik" 
                               placeholder="Masukkan NIK Anda" 
                               maxlength="16"
                               required 
                               autofocus />
                    </div>

                    <button class="btn" type="submit" name="kirim_otp">Kirim Kode OTP</button>
                </form>
                
                <div class="back-link">
                    <a href="../index.php">← Kembali ke Login</a>
                </div>

            </div>
        </div>

        <div class="col-right">
            <img class="hero-img" src="../assets/img/kantordesa.jpg" alt="Kantor Desa Wakanda">
        </div>
    </div>

</body>
</html>