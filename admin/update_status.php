<?php
include "../config.php";

if (!isset($_GET['id']) || !isset($_GET['status'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$status_aksi = $_GET['status'];
$redirect_url = "detail_laporan.php?id=$id";

// STATUS 3 = SELESAI
if ($status_aksi == 3) {
    $query = "UPDATE laporan SET status_id = 3 WHERE id = $id";
    $pesan = "Laporan berhasil diselesaikan!";
}

// HAPUS
elseif ($status_aksi == 'hapus') {
    $query = "DELETE FROM laporan WHERE id = $id";
    $pesan = "Laporan berhasil dihapus permanen!";
    $redirect_url = "index.php";
}

// STATUS TIDAK VALID
else {
    echo "<script>alert('Aksi tidak valid'); window.location='index.php';</script>";
    exit;
}

// EKSEKUSI QUERY
if (mysqli_query($db, $query)) {
    echo "<script>alert('$pesan'); window.location='$redirect_url';</script>";
} else {
    echo "<script>alert('Gagal menjalankan aksi: " . mysqli_error($db) . "'); window.location='$redirect_url';</script>";
}
?>
