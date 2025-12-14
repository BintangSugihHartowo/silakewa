<?php
// auth/register.php - Registrasi dengan OTP

include '../config.php'; // Pastikan di config.php koneksinya bernama $db

if (isset($_POST['register'])) {

    // Ambil form
    $nik        = htmlspecialchars($_POST['nik']);
    $telpon     = htmlspecialchars($_POST['telpon']);
    $nama       = htmlspecialchars($_POST['nama']);
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi_password'];

    // Validasi password
    if ($password !== $konfirmasi) {
        $error = "Konfirmasi sandi tidak sesuai!";
    } else {

        // Cek apakah user sudah ada
        $cek = mysqli_query($db, "SELECT * FROM users WHERE nik='$nik' OR no_hp='$telpon'");

        if (mysqli_num_rows($cek) > 0) {
            $error = "NIK atau No Telpon sudah terdaftar!";
        } else {

            // Hash password
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);

            // Generate OTP
            $otp = rand(100000, 999999);
            $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

            // Insert user baru + OTP
            $query = "
                INSERT INTO users (nik, nama_lengkap, no_hp, password, role, otp_code, otp_expiry)
                VALUES ('$nik', '$nama', '$telpon', '$pass_hash', 'warga', '$otp', '$expiry')
            ";

            if (mysqli_query($db, $query)) {

                // Berhasil → tampilkan OTP dan redirect
                echo "
                <script>
                    alert('Pendaftaran berhasil! Kode OTP Anda: $otp');
                    window.location.href = 'verify_otp.php?telpon=$telpon&type=register';
                </script>";
                exit;

            } else {
                $error = "Gagal mendaftar: " . mysqli_error($db);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Haloo Warga Desa Wakanda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            display: flex;
            width: 800px;
            max-width: 90%;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        .login-form {
            padding: 40px;
            flex: 1;
        }

        .login-image {
            flex: 1;
            overflow: hidden;
        }

        .login-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-size: .9rem;
        }

        input[type="text"],
        input[type="number"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .btn-daftar {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: #4A90E2;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            transition: .3s;
        }

        .btn-daftar:hover {
            background-color: #357ABD;
        }

        .alert-error {
            color: #900;
            background: #ffcccc;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .link-bawah {
            text-align: center;
            margin-top: 20px;
            font-size: .9rem;
        }

        .link-bawah a {
            color: #4A90E2;
            font-weight: 600;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .login-container { flex-direction: column; }
            .login-image { display: none; }
            .login-form { padding: 30px; }
        }
    </style>
</head>
<body>

<div class="login-container">

    <div class="login-form">

        <h2 style="margin: 30px 0;">Haloo Warga Desa Wakanda</h2>
        <p style="text-align:center; margin-bottom:30px; color:#555;">Daftar Akun</p>

        <?php if(isset($error)): ?>
            <p class="alert-error"><?= $error ?></p>
        <?php endif; ?>

        <form action="" method="POST">

            <div class="form-group">
                <label for="nik">NIK</label>
                <input type="text" name="nik" required>
            </div>

            <div class="form-group">
                <label for="telpon">No Telpon</label>
                <input type="number" name="telpon" required>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label for="password">Sandi</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Sandi</label>
                <input type="password" name="konfirmasi_password" required>
            </div>

            <button type="submit" name="register" class="btn-daftar">DAFTAR</button>

        </form>

        <div class="link-bawah">
            Sudah punya akun? <a href="../index.php">Masuk di sini</a>
        </div>

    </div>

    <div class="login-image">
        <img src="../assets/img/kantordesa.jpg" alt="Desa">
    </div>

</div>

</body>
</html>
