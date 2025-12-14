<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// PERBAIKAN SINTAKS: Menggunakan __DIR__ (double underscore)
include __DIR__ . "/../config.php";

// Cek koneksi
if (!$db) {
    die("Koneksi database gagal.");
}

// MODIFIKASI QUERY: Hanya ambil laporan yang status_id = 1 (Baru/Belum Diverifikasi)
$query_sql = "SELECT id, title, description, created_at, location, status_id FROM laporan WHERE status_id = 1 ORDER BY created_at DESC";

$result = mysqli_query($db, $query_sql);

if (!$result) {
    die("Query Error: " . mysqli_error($db));
}

/**
 * Fungsi pembantu untuk menerjemahkan status_id ke teks
 */
function getStatusText($statusId) {
    switch ($statusId) {
        case 1:
            return "Baru";
        case 2:
            return "Proses";
        case 3:
            return "Selesai";
        case 4:
            return "Ditolak";
        default:
            return "Tidak Diketahui";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Baru - Belum Diverifikasi</title>
    <link rel="stylesheet" href="../assets/css/laporan_baru.css"> 
    <style>
    /* Menambahkan sedikit CSS agar status berwarna */
    .status-baru { color: blue; font-weight: bold; }
    .status-proses { color: orange; font-weight: bold; }
    .status-selesai { color: green; font-weight: bold; }
    .status-ditolak { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <header class="header1">
            <a href="index.php" class="back-arrow" style="cursor:pointer;"> 
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24px" height="24px">
                    <path d="M0 0h24v24H0z" fill="none"/>
                    <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                </svg>
            </a>
            <h1>Daftar Laporan Baru (Belum Diverifikasi)</h1>
        </header>

        <main class="content">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Cek apakah ada hasil
                        if (mysqli_num_rows($result) > 0) {
                            $no = 1; // Inisialisasi nomor urut
                            while ($row = mysqli_fetch_assoc($result)) { 
                                // Tentukan teks status dan kelas CSS (meskipun statusnya pasti 'Baru')
                                $statusText = getStatusText($row['status_id']);
                                $statusClass = 'status-' . strtolower($statusText);
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td> 
                                    <td><?= htmlspecialchars($row['description']) ?></td>
                                    <td><?= htmlspecialchars($row['created_at']) ?></td> 
                                    <td><?= htmlspecialchars($row['location']) ?></td>
                                    <td><span class="<?= $statusClass ?>"><?= $statusText ?></span></td>
                                    <td>
                                        <a href="detail_laporan.php?id=<?= htmlspecialchars($row['id']) ?>" class="btn btn-detail">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada laporan baru yang perlu diverifikasi saat ini.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>