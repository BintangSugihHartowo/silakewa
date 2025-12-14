<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start(); // WAJIB! agar bisa ambil id_user

include "../../config.php";

// Cek Login
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Anda harus login terlebih dahulu'); window.location='../../index.php';</script>";
    exit;
}

// Ambil ID user yang sedang login
$id_user = $_SESSION['id_user'];

// Ambil data dari form
$keluhan = $_POST['keluhan'];
$lokasi = $_POST['lokasi'];
$deskripsi = $_POST['deskripsi'];

$foto = "";

// --- Proses upload foto ---
if (!empty($_FILES['foto']['name'])) {

    $target_dir = __DIR__ . "/../../upload/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["foto"]["name"]);
    $target_file = $target_dir . $file_name;

    $file_tmp = $_FILES["foto"]["tmp_name"];
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    $allowed = ["jpg", "jpeg", "png"];
    if (!in_array($file_type, $allowed)) {
        echo "<script>alert('Format foto harus JPG/PNG'); window.history.back();</script>";
        exit;
    }

    if (move_uploaded_file($file_tmp, $target_file)) {
        $foto = $file_name;
    } else {
        echo "<script>alert('Gagal mengupload foto'); window.history.back();</script>";
        exit;
    }
}

// --- Simpan ke database ---
$query = "INSERT INTO laporan 
            (user_id, status_id, title, description, location, image_path)
          VALUES 
            ('$id_user', 1, '$keluhan', '$deskripsi', '$lokasi', '$foto')";

if (mysqli_query($db, $query)) {
    echo "<script>alert('Laporan berhasil dikirim'); window.location='../index.php';</script>";
} else {
    echo "Database Error: " . mysqli_error($db);
}
?>
