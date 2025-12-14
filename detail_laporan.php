<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "config.php";

// Pastikan ada parameter ID
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = intval($_GET['id']);

// AMBIL DATA SESUAI TABEL KAMU ❗❗
$query = mysqli_query($db, "
    SELECT 
        id,
        status_id,
        title,
        description,
        location,
        image_path,
        admin_notes,
        admin_response_desc,
        admin_response_loc,
        admin_response_photo,
        created_at
    FROM laporan
    WHERE id = $id
");

if (mysqli_num_rows($query) == 0) {
    die("Laporan tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);

// Tentukan foto
$foto = !empty($data['image_path'])
    ? "upload/" . $data['image_path']
    : "assets/img/no-image.png";

// Fungsi status
function getStatusName($id) {
    switch ($id) {
        case 1: return "Baru";
        case 2: return "Proses";
        case 3: return "Selesai";
        case 4: return "Ditolak";
        default: return "Tidak Diketahui";
    }
}

function getStatusBadge($id) {
    $status = getStatusName($id);
    $class = "";
    if ($id == 1) $class = "st-menunggu";
    if ($id == 2) $class = "st-proses";
    if ($id == 3) $class = "st-selesai";
    if ($id == 4) $class = "st-ditolak";

    return "<span class='status-badge $class'>$status</span>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Laporan #<?= $data['id']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container {
            max-width: 900px; margin: 40px auto; background: #fff;
            padding: 20px; border-radius: 10px;
        }
        .status-badge { padding: 6px 12px; border-radius: 15px; color: #fff; font-weight: bold; }
        .st-menunggu { background: #1a5fffff; }
        .st-proses { background: #f39c12; }
        .st-selesai { background: #27ae60; }
        .st-ditolak { background: #e74c3c; }
        .info-group { margin-bottom: 15px; }
        .info-field { width: 100%; padding: 10px; background: #f7f7f7; border: 1px solid #ddd; border-radius: 6px; }
        .reject-box { background: #ffecec; padding: 15px; border-left: 4px solid #e74c3c; border-radius: 6px; }
        .back-button { color:#000; font-size:18px; padding:5px 10px; text-decoration:none; }
        .back-button:hover { background:#eee; }
    </style>
</head>

<body>
<div class="container">

    <h2><a href="warga/index.php" class="back-button">
            <i class="fas fa-arrow-left" style="color: #000;"></i>
        </a>Detail Laporan #<?= $data['id']; ?></h2>
    
    <?= getStatusBadge($data['status_id']); ?>
    <br><br>

    <img src="<?= $foto; ?>" style="width:100%; max-height:400px; object-fit:cover; border-radius:8px">

    <br><br>

    <?php if ($data['status_id'] == 4): ?>
        <div class="reject-box">
            <b>Alasan Ditolak:</b>
            <p><?= htmlspecialchars($data['admin_notes']); ?></p>
        </div>
    <?php endif; ?>

    <div class="info-group">
        <label>Judul Laporan</label>
        <input class="info-field" value="<?= htmlspecialchars($data['title']); ?>" readonly>
    </div>

    <div class="info-group">
        <label>Deskripsi</label>
        <textarea class="info-field" rows="4" readonly><?= htmlspecialchars($data['description']); ?></textarea>
    </div>

    <div class="info-group">
        <label>Lokasi</label>
        <input class="info-field" value="<?= htmlspecialchars($data['location']); ?>" readonly>
    </div>

    <div class="info-group">
        <label>Tanggal Lapor</label>
        <input class="info-field" value="<?= $data['created_at']; ?>" readonly>
    </div>

</div>
</body>
</html>
