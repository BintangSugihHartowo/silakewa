
<!DOCTYPE html>
<html>
<head>
    <title>Detail</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            margin:0;
            background:#ffffff;
        }

        /* Header Hijau */
        .header{
            background:#2ecc71;
            padding:22px 25px;
            display:flex;
            align-items:center;
            gap:20px;
            color:white;
            font-size:28px;
            font-weight:bold;
        }

        .back{
            font-size:32px;
            cursor:pointer;
        }

        .container{
            padding:40px 50px;
        }

        .row{
            display:flex;
            gap:40px;
        }

        img{
            width:420px;
            height:auto;
            border-radius:10px;
            object-fit:cover;
        }

        label{
            font-size:17px;
            font-weight:bold;
        }

        textarea{
            width:100%;
            height:130px;
            padding:12px;
            margin-top:8px;
            font-size:16px;
            border:1px solid #cfcfcf;
            border-radius:8px;
            resize:none;
            background:#fdfdfd;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <span class="back" onclick="history.back()">&#8592;</span>
    Detail
</div>

<!-- CONTENT -->
<div class="container">
    <div class="row">

        <!-- FOTO -->
        <img src="../uploads/<?= $data['foto']; ?>" alt="gambar">

        <!-- KANAN -->
        <div style="flex:1;">

            <label>Deskripsi Keluhan</label>
            <textarea readonly><?= $data['deskripsi']; ?></textarea>

            <br><br>

            <label>Lokasi</label>
            <textarea readonly><?= $data['lokasi']; ?></textarea>

        </div>

    </div>
</div>

</body>
</html>
