<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// Mundur 2 folder karena posisi file ini ada di warga/laporan/
include '../../config.php'; 

// Cek Login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../../index.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$title_page = "Semua Laporan";

// --- LOGIKA FILTER STATUS ---
// Menangkap data dari Dashboard (misal ?status=1 untuk laporan baru)
$where_status = "";
if (isset($_GET['status'])) {
    $status_id = mysqli_real_escape_string($db, $_GET['status']);
    $where_status = "AND status_id = '$status_id'";
    
    // Ubah judul halaman sesuai filter
    if($status_id == 1) $title_page = "Laporan Baru";
    elseif($status_id == 2) $title_page = "Sedang Diproses";
    elseif($status_id == 3) $title_page = "Laporan Selesai";
    elseif($status_id == 4) $title_page = "Laporan Ditolak";
}

// QUERY DATA (Tanpa Limit 5, jadi muncul semua)
// QUERY DATA YANG SUDAH DIPERBAIKI
$query = "SELECT * FROM laporan 
          WHERE user_id='$id_user' 
          $where_status 
          ORDER BY created_at DESC";


$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title_page; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f7; padding: 20px; color: #333; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; }
        .btn-back { text-decoration: none; color: white; background: #3f51b5; padding: 8px 15px; border-radius: 5px; display: flex; align-items: center; gap: 5px; font-size: 14px; }
        .btn-back:hover { background: #303f9f; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #e3f2fd; color: #3f51b5; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f9f9f9; }

        .status-badge { padding: 5px 10px; border-radius: 15px; color: white; font-size: 12px; font-weight: bold; }
        .bg-1 { background: #2196f3; } /* Baru */
        .bg-2 { background: #ff9800; } /* Proses */
        .bg-3 { background: #4caf50; } /* Selesai */
        .bg-4 { background: #f44336; } /* Ditolak */

        .btn-detail { background: #00bcd4; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2 style="margin:0;"><?= $title_page; ?></h2>
        <a href="../index.php" class="btn-back">← Kembali ke Dashboard</a>
    </div>

    <div style="overflow-x: auto;">
        <table border="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul / Keluhan</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): 
                        $st = $row['status_id'];
                        $st_text = ["", "Baru", "Proses", "Selesai", "Ditolak"][$st] ?? "Unknown";
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['title'] ?? substr($row['description'], 0, 30)); ?></td>
                        <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                        <td><?= htmlspecialchars($row['location']); ?></td>
                        <td><span class="status-badge bg-<?= $st; ?>"><?= $st_text; ?></span></td>
                        <td>
                            <a href="../../detail_laporan.php?id=<?= $row['id']; ?>" class="btn-detail">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding: 20px;">Tidak ada data laporan ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>