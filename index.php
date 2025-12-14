<?php
session_start();
include 'config.php';

// Jika sudah login langsung lempar
if (isset($_SESSION['login_status']) && $_SESSION['login_status'] === true) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: warga/index.php");
    }
    exit;
}

// Proses Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik      = mysqli_real_escape_string($db, $_POST['nik']);
    $password = $_POST['sandi'];

    // Cek user berdasarkan NIK
    $query  = "SELECT * FROM users WHERE nik = '$nik' LIMIT 1";
    $result = mysqli_query($db, $query);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);

        // Verifikasi password (hash)
        if (password_verify($password, $data['password'])) {

            // Set Session
            $_SESSION['login_status'] = true;
            $_SESSION['id_user']      = $data['id_user'];
            $_SESSION['nama']         = $data['nama_lengkap'];
            $_SESSION['role']         = $data['role'];
            $_SESSION['foto_profil']  = $data['foto_profil'];

            // Redirect sesuai role
            if ($data['role'] == 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: warga/index.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "NIK tidak terdaftar!";
    }
}
?>


<html lang="id"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Haloo Warga Desa Wakanda</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style_user.css"> 
    
    <style>
        /* CSS KHUSUS UNTUK TAMPILAN LOGIN (Sesuai Gambar Anda) */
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

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
            font-size: 0.9rem;
        }

        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .btn-masuk {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background-color: #4A90E2;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-masuk:hover {
            background-color: #357ABD;
        }

        .text-center {
            text-align: center;
            margin: 15px 0;
        }
        
        .lupa-sandi {
            display: block;
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: #4A90E2;
            text-decoration: none;
        }

        .daftar-link, .admin-link {
            color: #4A90E2;
            text-decoration: none;
            font-weight: 600;
        }
        
        /* Media Query untuk Mobile */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                width: 95%;
            }
            .login-image {
                display: none;
            }
            .login-form {
                padding: 30px;
            }
        }
    </style>
</head>
<body>

    
    <div class="login-container">
        
        <div class="login-form">
            <h1 style="font-size: 1.5rem; margin-top: 0;">login</h1>
            <h2 style="font-size: 1.8rem; margin: 30px 0 30px 0;">Haloo Warga Desa Wakanda</h2>
            
            <form action="" method="POST"> 
                
                <div class="form-group">
                    <label for="nik">NIK</label>
                    <input type="text" id="nik" name="nik" placeholder="NIK" required="">
                </div>
                
                <div class="form-group">
                    <label for="sandi">Sandi</label>
                    <input type="password" id="sandi" name="sandi" placeholder="Sandi" required=""><br>
                </div>
                <a href="auth/lupa_password.php" class="lupa-sandi">Lupa sandi?</a>
                
                <button type="submit" name="login" class="btn-masuk">MASUK</button> 
            </form>
            <div class="text-center">
                <p>Atau</p>
                <p>Belum punya akun? <a href="auth/register.php" class="daftar-link">Daftar</a></p>
                
                <p><a href="admin/dashboard.php" class="admin-link">admin</a></p> 
            </div>
            
        </div>
        
        <div class="login-image">
            <img src="assets/img/kantordesa.jpg" alt="Gambar Latar Belakang Desa">
        </div>
    </div>


</body></html>