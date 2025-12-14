<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "../config.php";

// Status mapping sesuai status_id
$status_map = [
    1 => 'baru',
    2 => 'proses',
    3 => 'selesai',
    4 => 'ditolak'
];

// Pastikan ID laporan diterima
if (!isset($_GET['id'])) {
    die("ID laporan tidak ditemukan.");
}

$id = intval($_GET['id']);


// ======================
// LOGIKA VERIFIKASI
// ======================
if (isset($_POST['verifikasi_laporan'])) {
    $id_verif = intval($_POST['id_laporan_verif']);

    $q_ver = "UPDATE laporan SET status_id = 2 WHERE id = $id_verif";

    if (mysqli_query($db, $q_ver)) {
        header("Location: detail_laporan.php?id=$id_verif&msg=verif_sukses");
        exit;
    } else {
        echo "<script>alert('Gagal memverifikasi: " . mysqli_error($db) . "');</script>";
    }
}


// ======================
// LOGIKA TOLAK LAPORAN
// ======================
if (isset($_POST['tolak_laporan'])) {
    $id_tolak = intval($_POST['id_laporan_tolak']);
    $alasan   = mysqli_real_escape_string($db, $_POST['alasan_penolakan']);

    // catat alasan sebagai admin_notes
    $q_tolak = "UPDATE laporan SET status_id = 4, admin_notes = '$alasan' WHERE id = $id_tolak";

    if (mysqli_query($db, $q_tolak)) {
        header("Location: detail_laporan.php?id=$id_tolak&msg=tolak_sukses");
        exit;
    } else {
        echo "<script>alert('Gagal menolak: " . mysqli_error($db) . "');</script>";
    }
}


// ======================
// AMBIL DATA LAPORAN
// ======================
$query = mysqli_query($db, "SELECT * FROM laporan WHERE id = $id");

if (mysqli_num_rows($query) == 0) {
    die("Laporan tidak ditemukan.");
}

$data = mysqli_fetch_assoc($query);

// terjemahkan status_id ke teks
$status_laporan = $status_map[$data['status_id']] ?? 'baru';

// path foto
$foto = !empty($data['image_path']) ? "../upload/" . $data['image_path'] : "../assets/img/no-image.png";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>
    <link rel="stylesheet" href="../assets/css/detail_laporan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        .btn-verif { background: #63ee61; color: white; padding: 8px 12px; border-radius: 5px; border: none; cursor: pointer; font-weight: 600; }
        .btn-verif:hover { background: #12e60e; }

        .btn-aksi { padding: 8px 12px; border-radius: 5px; color:white; text-decoration:none; font-size:12px; font-weight:600; }
        .bg-red { background:#c0392b; }
        .bg-blue { background:#3498db; }

        .header { display:flex; align-items:center; gap:15px; padding:10px 0; }
        .back-button { color:#333; font-size:18px; padding:5px 10px; text-decoration:none; }
        .back-button:hover { background:#eee; }
        .action-buttons-section { margin-top:20px; padding:15px 0; border-top:1px solid #a4a4a4ff; text-align:center; }

        /* Modal */
        .modal-bg { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; }
        .modal-box { background:white; padding:20px; width:350px; margin:120px auto; border-radius:8px; }
    </style>
</head>

<body>

<div class="container">

    <header class="header">
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1>Detail Laporan (Status: <?= ucfirst($status_laporan); ?>)</h1>
    </header>

    <main class="content">
        <div class="detail-container">

            <div class="image-section">
                <img src="<?php echo $foto; ?>" alt="Foto laporan" class="complaint-image">
            </div>

            <div class="info-section">
                <div class="info-group">
                    <label>Deskripsi</label>
                    <textarea class="info-field" readonly><?= $data['description']; ?></textarea>
                </div>

                <div class="info-group">
                    <label>Lokasi</label>
                    <textarea class="info-field" readonly><?= $data['location']; ?></textarea>
                </div>

                <div class="info-group">
                    <label>Tanggal</label>
                    <input class="info-field" value="<?= $data['created_at']; ?>" readonly>
                </div>

                <?php if (!empty($data['admin_notes'])) { ?>
                <div class="info-group">
                    <label>Catatan Admin</label>
                    <textarea class="info-field" readonly><?= $data['admin_notes']; ?></textarea>
                </div>
                <?php } ?>
            </div>

            <div class="action-buttons-section">

                <?php if($status_laporan == 'baru') { ?>
                    <button onclick="bukaModalVerif(<?= $data['id']; ?>)" class="btn-verif">
                        <i class="fas fa-check"></i> Verifikasi
                    </button>

                    <button onclick="bukaModalTolak(<?= $data['id']; ?>)" class="btn-aksi bg-red">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                <?php } ?>

                <?php if($status_laporan == 'proses') { ?>
                    <a href="update_status.php?id=<?= $data['id']; ?>&status=3" class="btn-aksi bg-blue" onclick="return confirm('Selesaikan laporan ini?')">
                        <i class="fas fa-check-double"></i> Selesai
                    </a>
                <?php } ?>

                <?php if($status_laporan != 'hapus') { ?>
                    <a href="update_status.php?id=<?= $data['id']; ?>&status=hapus" class="btn-aksi bg-red" onclick="return confirm('Hapus permanen laporan ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                <?php } ?>

            </div>
        </div>
    </main>

</div>


<!-- ================== MODAL VERIFIKASI ================== -->
<div id="modalVerif" class="modal-bg">
    <div class="modal-box">
        <h3>Verifikasi Laporan?</h3>

        <form method="POST">
            <input type="hidden" name="id_laporan_verif" id="id_verif">
            <button type="submit" name="verifikasi_laporan" class="btn-verif">Ya, Verifikasi</button>
            <button type="button" onclick="tutupModalVerif()">Batal</button>
        </form>
    </div>
</div>


<!-- ================== MODAL TOLAK ================== -->
<div id="modalTolak" class="modal-bg">
    <div class="modal-box">
        <h3>Tolak Laporan</h3>

        <form method="POST">
            <input type="hidden" name="id_laporan_tolak" id="id_tolak">

            <label>Alasan Penolakan:</label>
            <textarea name="alasan_penolakan" required></textarea>

            <br><br>

            <button type="submit" name="tolak_laporan" class="btn-aksi bg-red">Tolak</button>
            <button type="button" onclick="tutupModalTolak()">Batal</button>
        </form>
    </div>
</div>


<script>
// buka modal verif
function bukaModalVerif(id) {
    document.getElementById('id_verif').value = id;
    document.getElementById('modalVerif').style.display = 'block';
}
function tutupModalVerif() {
    document.getElementById('modalVerif').style.display = 'none';
}

// buka modal tolak
function bukaModalTolak(id) {
    document.getElementById('id_tolak').value = id;
    document.getElementById('modalTolak').style.display = 'block';
}
function tutupModalTolak() {
    document.getElementById('modalTolak').style.display = 'none';
}
</script>

</body>
</html>
