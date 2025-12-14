

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Terbaru</title>
    <style>
        body{
            margin:0;
            background:#f5f5f5;
            font-family: 'Arial', sans-serif;
        }
        .header{
            background:#1e73e8;
            padding:20px 30px;
            color:white;
            font-size:26px;
            font-weight:bold;
            display:flex;
            align-items:center;
            gap:15px;
        }
        .header .back{
            font-size:30px;
            cursor:pointer;
        }

        table{
            width:95%;
            margin:20px auto;
            border-collapse:collapse;
            background:white;
            border-radius:8px;
            overflow:hidden;
            font-size:14px;
        }
        th{
            background:#fafafa;
            text-align:left;
            padding:12px;
            color:#555;
            font-weight:bold;
            border-bottom:1px solid #eee;
        }
        td{
            padding:12px;
            border-bottom:1px solid #f0f0f0;
        }
        .btn-verifikasi{
            background:#1e73e8;
            padding:7px 14px;
            border-radius:20px;
            color:white;
            font-size:12px;
            border:none;
            cursor:pointer;
        }
        .btn-detail{
            background:#2ecc71;
            padding:7px 14px;
            border-radius:20px;
            color:white;
            font-size:12px;
            border:none;
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="header">
    <span class="back" onclick="history.back()">&#8592;</span>
    Laporan Terbaru
</div>

<table>
    <tr>
        <th style="width:50px;">ID</th>
        <th>Deskripsi</th>
        <th style="width:180px;">Tanggal</th>
        <th>Lokasi</th>
        <th style="width:130px;">Status</th>
        <th style="width:100px;">Action</th>
    </tr>

    <?php
    while($row = mysqli_fetch_assoc($query)){
    ?>
    <tr>
        <td><?php echo sprintf("%02d", $row['id']); ?></td>
        <td><?php echo $row['deskripsi']; ?></td>
        <td><?php echo date("F j, Y", strtotime($row['tanggal'])); ?></td>
        <td><?php echo nl2br($row['lokasi']); ?></td>
        <td>
            <button class="btn-verifikasi">VERIVIKASI</button>
        </td>
        <td>
            <a href="detail.php?id=<?php echo $row['id']; ?>">
                <button class="btn-detail">Detail</button>
            </a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
