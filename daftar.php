<?php
// Wajib: memulai sesi untuk menampilkan pesan error setelah redirect
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Daftar - Desa Wakanda</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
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
            padding: 20px;
        }
        .col-right {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #007bff;
            overflow: hidden;
        }
        .hero-img {
            max-width: 100%;
            height: auto;
            object-fit: cover;
            opacity: 0.85;
        }
        .form-card {
            max-width: 400px;
            width: 100%;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            background-color: #fff;
        }
        .h1 {
            font-size: 28px;
            font-weight: bold;
            line-height: 1.2;
            margin-bottom: 25px;
            color: #333;
        }
        .field {
            margin-bottom: 18px;
        }
        .field label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        .input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: bold;
            margin-top: 10px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="split">
        <div class="col-left">
            <div class="form-card">
                <div class="h1">Haloo Warga<br>Desa Wakanda</div>

                <?php 
                // Tampilkan pesan error jika ada
                if (isset($_SESSION['error'])) {
                    echo '<p style="color: red; background: #fee; padding: 10px; border-radius: 5px; text-align: center;">' . htmlspecialchars($_SESSION['error']) . '</p>';
                    unset($_SESSION['error']);
                }
                ?>

                <form action="otp_prosess.php" method="POST">
                    <div class="field">
                        <label>NIK</label>
                        <input class="input" type="text" name="nik" required />
                    </div>

                    <div class="field">
                        <label>No Telpon</label>
                        <input class="input" type="text" name="notlp" required />
                    </div>

                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input class="input" type="text" name="name" required />
                    </div>

                    <div class="field">
                        <label>Sandi</label>
                        <input class="input" type="password" name="password" required />
                    </div>

                    <div class="field">
                        <label>Konfirmasi Sandi</label>
                        <input class="input" type="password" name="konfirmasi_password" required />
                    </div>

                    <button class="btn" type="submit" name="daftar">DAFTAR</button>
                </form>
                
                <p style="margin-top: 15px; text-align: center; font-size: 14px;">Sudah punya akun? <a href="login.php" style="color: #007bff; text-decoration: none; font-weight: bold;">Login di sini</a></p>
            </div>
        </div>

        <div class="col-right">
            <img class="hero-img" src="assets/img/kantordesa.jpg" alt="gambar desa wakanda">
        </div>
    </div>
</body>
</html>