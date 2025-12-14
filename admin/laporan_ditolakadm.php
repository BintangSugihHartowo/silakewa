<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . "/../config.php";

// Cek koneksi
if (!$db) {
    die("Koneksi database gagal.");
}

$result = mysqli_query($db, "SELECT * FROM laporan WHERE status_id = 4 ORDER BY created_at DESC");

if (!$result) {
    die("Query Error: " . mysqli_error($db));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Ditolak</title>
    <link rel="stylesheet" href="../assets/css/laporan_baru.css">
</head>
<body>
    <div class="container">
        <header class="header4">
            <a href="index.php" class="back-arrow" style="cursor:pointer;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24px" height="24px">
                    <path d="M0 0h24v24H0z" fill="none"/>
                    <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
                </svg>
            </a>
            <h1>Laporan Ditolak</h1>
        </header>

        <main class="content">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                         while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td><?= htmlspecialchars($row['description']) ?></td>
                                <td><?= $row['created_at'] ?></td>
                                <td><?= htmlspecialchars($row['location']) ?></td>
                                <td><?= $row['status_id'] ?></td>
                                <td>
                                    <a href="detail_laporan.php?id=<?= $row['id'] ?>" class="btn btn-detail">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
