<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// PATH KE CONFIG.PHP SUDAH BENAR (file di root)
include 'config.php'; 

$is_session_lost = false;
$error_message = $_SESSION['otp_error'] ?? '';
unset($_SESSION['otp_error']);

// 1. Cek Sesi Kunci
if (!isset($_SESSION['user_id_for_otp']) || !isset($_SESSION['phone_number_for_otp'])) {
    $is_session_lost = true;
    $phone_number = "Nomor Anda";
    $nik = "";
} else {
    $user_id = $_SESSION['user_id_for_otp'];
    $phone_number = $_SESSION['phone_number_for_otp'];
    $debug_otp = $_SESSION['otp_code_debug'] ?? 'Kode tidak ditemukan'; 
    
    // Ambil NIK dari database
    $query_user = mysqli_query($db, "SELECT nik FROM user WHERE id_user='$user_id'");
    $user_data = mysqli_fetch_assoc($query_user);
    $nik = $user_data['nik'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Verifikasi OTP - Desa Wakanda</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <style>
        .otp-debug-info {
            background-color: #fff3cd; 
            color: #856404;
            border: 1px solid #ffeeba;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
        }
        .error-message {
            color: red;
            background: #fee;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="split">
        <div class="col-left">
            <div class="form-card">
                <div class="h1">Pastikan nomor anda sesuai</div>
                <div class="lead">Periksa Whatsapp atau SMS anda.<br>Kami telah mengirimkan kode OTP ke nomor <b><?= htmlspecialchars($phone_number) ?></b>.</div>

                <?php if ($is_session_lost): ?>
                    <div class="error-message" style="margin-bottom: 15px;">
                        ERROR: SESI VERIFIKASI HILANG. Silakan daftar ulang.
                    </div>
                <?php else: ?>
                    
                    <div class="otp-debug-info">
                        KODE OTP UJI COBA: <?= htmlspecialchars($debug_otp) ?> 
                    </div>
                    <?php if ($error_message): ?>
                        <div class="error-message"><?= htmlspecialchars($error_message) ?></div>
                    <?php endif; ?>

                    <form id="otpForm" method="POST" action="otp_proces_verify.php"> 

                        <input type="hidden" name="nik" value="<?= htmlspecialchars($nik) ?>">

                        <div class="otp-row">
                            <input maxlength="1" class="otp-box" id="o1" />
                            <input maxlength="1" class="otp-box" id="o2" />
                            <input maxlength="1" class="otp-box" id="o3" />
                            <input maxlength="1" class="otp-box" id="o4" />
                            <input maxlength="1" class="otp-box" id="o5" />
                            <input maxlength="1" class="otp-box" id="o6" />
                        </div>

                        <input type="hidden" name="otp" id="otp_value">

                        <button class="btn" type="submit" name="verify">Kirim</button>
                    </form>
                <?php endif; ?>

                <div class="small-center" style="margin-top:18px;">
                    <a class="link" href="#">Kirim Ulang Kode</a>
                </div>
            </div>
        </div>

        <div class="col-right">
            <img class="hero-img" src="assets/img/kantordesa.jpg" alt="gambar desa wakanda">
        </div>
    </div>


<script>
    const boxes = document.querySelectorAll(".otp-box");

    // Auto focus to next input
    boxes.forEach((box, index) => {
        box.addEventListener("input", () => {
            if (box.value.length === 1 && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }
        });
    });

    // Gabungkan OTP sebelum submit
    document.getElementById("otpForm").addEventListener("submit", function(e){
        let otp = "";
        boxes.forEach(b => otp += b.value);
        
        // Cek apakah OTP sudah 6 digit sebelum submit
        if (otp.length !== 6) {
            e.preventDefault();
            alert("Harap masukkan 6 digit kode OTP.");
            return false;
        }

        document.getElementById("otp_value").value = otp;
    });
</script>

</body>
</html>