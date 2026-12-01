<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Paparan Biodata</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
        }
        .box {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            margin-top: 0;
            color: #222;
        }
        p {
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
            margin: 10px 0;
        }
        .btn-link {
            display: inline-block;
            margin-top: 15px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 4px;
        }
        .btn-link:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>Biodata Pelajar</h2>

        <p><b>Nama:</b> <?php echo $_SESSION['nama'] ?? ''; ?></p>
        <p><b>No. Matrik:</b> <?php echo $_SESSION['matrik'] ?? ''; ?></p>
        <p><b>Kelas:</b> <?php echo $_SESSION['kelas'] ?? ''; ?></p>
        <p><b>Jantina:</b> <?php echo $_SESSION['jantina'] ?? ''; ?></p>
        <p><b>Telefon:</b> <?php echo $_SESSION['telefon'] ?? ''; ?></p>
        <p><b>Alamat:</b> <?php echo $_SESSION['alamat'] ?? ''; ?></p>

        <a class="btn-link" href="index.php">Isi Semula</a>
    </div>

</body>
</html>
