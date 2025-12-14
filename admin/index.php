<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan sesi dimulai jika Anda menggunakan fitur login/logout
session_start();
include '../config.php'; 
// Jika config.php ada di dalam folder SILAKEWA/admin/, path ini salah. 

// Ambil semua laporan
$query = mysqli_query($db, "SELECT * FROM laporan ORDER BY created_at DESC");

// Hitung statistik berdasarkan status_id
$count_baru    = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM laporan WHERE status_id = 1"))['jml'];
$count_proses  = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM laporan WHERE status_id = 2"))['jml'];
$count_selesai = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM laporan WHERE status_id = 3"))['jml'];
$count_ditolak = mysqli_fetch_assoc(mysqli_query($db, "SELECT COUNT(*) AS jml FROM laporan WHERE status_id = 4"))['jml'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Dashboard - Desa Wakanda</title>
    <style>
        /* ==================================== */
        /* GLOBAL STYLES */
        /* ==================================== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f7; /* Latar belakang abu-abu muda/biru langit */
            line-height: 1.6;
            margin: 0;
            color: #ffffffff;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            color: #ffffffff; /* Biru gelap untuk judul */
        }
        
        h2, h3 {
            color: #000000ff; /* Biru gelap untuk judul */
        }

        ul {
            padding: 0;
            list-style: none;
        }

        .header-blue {
            background-color: #3f51b5; /* Biru Indigo/Deep Blue */
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 4px rgba(71, 75, 118, 1); 
        }

        .header-flex {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* --- HEADER ACTIONS (PROFIL & LOGOUT SIBE-BY-SIDE) --- */
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px; /* Jarak antar tombol */
        }

        .profile-name-display {
            color: #fff;
            font-weight: 500;
            padding: 8px 10px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            font-size: 15px;
        }

        .btn-header {
            text-decoration: none;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            font-size: 14px;
        }

        .btn-header:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .profile-icon-small {
            display: inline-block;
            width: 20px;
            height: 20px;
            line-height: 20px;
            text-align: center;
            border-radius: 50%;
            background-color: #ffc107; /* Kuning/Orange */
            color: #3f51b5; /* Warna teks ikon */
            font-weight: bold;
            font-size: 12px;
            margin-right: 5px;
        }

        .logout-button {
            background-color: #e53935; /* Merah untuk Logout */
            padding: 8px 15px;
        }

        .logout-button:hover {
            background-color: #c62828; /* Merah lebih gelap saat hover */
        }

        /* ==================================== */
        /* STATS CARD STYLES */
        /* ==================================== */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-link {
            text-decoration: none;
            color: inherit;
        }

        .stat {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
        }

        .stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .icon {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            color: white;
        }

        .label {
            font-size: 14px;
            color: #78909c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .value {
            font-size: 36px;
            font-weight: 700;
            margin-top: 5px;
        }

        /* Warna untuk Stats Card */
        .stat-blue .icon { background-color: #2196f3; }
        .stat-blue .value { color: #2196f3; }

        .stat-yellow .icon { background-color: #ffc107; }
        .stat-yellow .value { color: #ff9800; }

        .stat-green .icon { background-color: #4caf50; }
        .stat-green .value { color: #4caf50; }

        .stat-red .icon { background-color: #f44336; }
        .stat-red .value { color: #f44336; }

        /* ==================================== */
        /* TABLE STYLES */
        /* ==================================== */
        .table-wrap {
            overflow-x: auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background-color: #e3f2fd; /* Header tabel biru sangat muda */
            color: #3f51b5;
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
            font-weight: 600;
            border-bottom: 2px solid #bbdefb;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9; /* Warna belang-belang */
        }

        tbody tr:hover {
            background-color: #e3f2fd; /* Hover warna biru sangat muda */
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #444;
        }

        .btn-detail {
            background-color: #00bcd4; /* Cyan */
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            transition: background-color 0.3s;
        }

        .btn-detail:hover {
            background-color: #0097a7;
        }

        /* Status Badges */
        .status-baru { background-color: #2196f3; } 
        .status-proses { background-color: #ff9800; } 
        .status-selesai { background-color: #4caf50; } 
        .status-ditolak { background-color: #f44336; } 

        .status-baru, .status-proses, .status-selesai, .status-ditolak {
            color: white;
            padding: 4px 8px;
            border-radius: 12px; 
            font-size: 12px;
            font-weight: 500;
            display: inline-block;
        }

        /* Table Action Row */
        .table-action-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .readmore {
            color: #3f51b5;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .readmore:hover {
            color: #1a426f;
        }

        .btn-lapor {
            background-color: #009688; /* Teal untuk tombol aksi */
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .btn-lapor:hover {
            background-color: #00796b;
        }

        /* ==================================== */
        /* FOOTER STYLES */
        /* ==================================== */
        .footer-blue {
            background-color: #263238; /* Biru gelap/Greyish Blue untuk Footer */
            color: white;
            padding: 40px 0 20px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }
        .footer h4 {
            color: #80cbc4; /* Mint/Teal muda cerah untuk judul footer */
            margin-bottom: 15px;
            font-weight: 600;
        }
        .footer ul li {
            margin-bottom: 8px;
            font-size: 14px;
        }

        .footer ul li a {
            color: inherit;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer ul li a:hover {
            color: #80cbc4;
        }

        .footer-blue p {
            margin: 0;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header class="header-blue">
  <div class="container header-flex">
    <h1 class=>Dashboard Admin</h1>

    <div class="header-actions">
      <a href="profiladm.php" class="btn-header">
        <span class="profile-icon-small">o</span> Profil Saya
      </a>

      <a href="../logout.php" class="btn-header logout-button">
        Logout
      </a>
      
      <span class="profile-name-display" title="Nama Lengkap Pengguna">
          <?= htmlspecialchars($user_data['username'] ?? 'Admin'); ?>
      </span>
    </div>
    </div>
</header>


    <main class="container" style="padding:28px 20px 40px 20px;">
        <div class="stats" style="text-align: center;">
            <a href="laporan_baruadm.php" class="stat-link">
                <div class="stat stat-blue">
                    <div class="icon">!</div>
                    <div class="label" style="font-weight: 900;">Laporan Baru</div>
                    <div class="value"><?php echo $count_baru; ?></div>
                </div>
            </a>

            <a href="laporan_prosesadm.php" class="stat-link">
                <div class="stat stat-yellow">
                    <div class="icon">⚙</div>
                    <div class="label" style="font-weight: 900;">Sedang Proses</div>
                    <div class="value"><?php echo $count_proses; ?></div>
                </div>
            </a>

            <a href="laporan_selesaiadm.php" class="stat-link">
                <div class="stat stat-green">
                    <div class="icon">✔</div>
                    <div class="label" style="font-weight: 900;">Selesai</div>
                    <div class="value"><?php echo $count_selesai; ?></div>
                </div>
            </a>

            <a href="laporan_ditolakadm.php" class="stat-link">
                <div class="stat stat-red">
                    <div class="icon">✖</div>
                    <div class="label" style="font-weight: 900;">Ditolak</div>
                    <div class="value"><?php echo $count_ditolak; ?></div>
                </div>
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$no = 1;
while ($lap = mysqli_fetch_assoc($query)) {

    // Mapping status_id ke teks
    $statusText = "";
    if ($lap['status_id'] == 1) $statusText = "Baru";
    if ($lap['status_id'] == 2) $statusText = "Proses";
    if ($lap['status_id'] == 3) $statusText = "Selesai";
    if ($lap['status_id'] == 4) $statusText = "Ditolak";
?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($lap['title']); ?></td>
                    <td><?php echo $lap['created_at']; ?></td>
                    <td><?php echo htmlspecialchars($lap['location']); ?></td>
                    <td><?php echo $statusText; ?></td>
                    <td>
                        <a href="detail_laporan.php?id=<?php echo $lap['id']; ?>" class="btn btn-detail">
                            Detail
                        </a>
                    </td>
                </tr>
<?php } ?>
                </tbody>
            </table>
        </div>
        <table>
        <tr><td>
            
        </td>
        
        </tr>
        </table>
    </main>

    <footer class="footer-blue">
        <div class="footer-grid">
            <div class="footer">
                <p style="font-weight:700; margin-bottom:12px;">Platform digital untuk Pelaporan Keluhan warga Desa Wakanda</p>
            </div>

            <div class="footer">
                <h4>Menu</h4>
                <ul style="padding:0; list-style:none; margin-top:12px;">
                    <li>Beranda</li>
                    <li>Laporkan Masalah</li>
                    <li>Cari Laporan</li>
                    <li>Tentang Kami</li>
                </ul>
            </div>

            <div class="footer">
                <h4>Kontak</h4>
                <p>Jl. terus, Desa wakanda,</p>
                <p>Desawakanda@gmail.com</p>
                <p>08123588413</p>
            </div>
        </div>

        <div style="max-width:1200px;margin:32px auto 0 auto;">
            <p style="text-align:center; opacity:0.95; margin:0;">© 2025 sistempelaporankeluhanwarga.com</p>
        </div>
    </footer>

    </body>
</html>