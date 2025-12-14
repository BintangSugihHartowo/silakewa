<?php
session_start();
// auth/login.php - Logika Proses Login dan Redirect Berdasarkan Role

// Perbaiki path koneksi untuk file yang berada di folder 'auth'
include '../config/database.php'; 
date_default_timezone_set('Asia/Jakarta');

// 1. Ambil data dari form POST
$nik_input = $_POST['nik'] ?? '';
$sandi_input = $_POST['sandi'] ?? '';

if (empty($nik_input) || empty($sandi_input)) {
    $error = "NIK dan Sandi wajib diisi.";
} else {
    // Escape string untuk keamanan SQL Injection
    $nik_input = mysqli_real_escape_string($koneksi, $nik_input);

    // 2. Cari user dan ambil semua data penting (id_user, password, role)
    $query = "SELECT id_user, password, role, nama_lengkap FROM users WHERE nik = '$nik_input'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // 3. Verifikasi Password
        if (password_verify($sandi_input, $user['password'])) {
            
            // Login Berhasil! Set Session.
            $_SESSION['login_status'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            
            $user_role = trim($user['role']);
            $_SESSION['role'] = $user_role;
            
            // 4. Pengarahan (Redirect) Berdasarkan Role
            if ($user_role == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit;

        } else {
            $error = "Sandi salah!";
        }
    } else {
        $error = "NIK tidak terdaftar!";
    }
}

// Jika terjadi error, kembali ke halaman login utama (index.php)
echo "<script>alert('Login Gagal: " . ($error ?? 'Terjadi kesalahan sistem') . "'); window.location='../index.php';</script>";
exit;
?>