<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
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
        input[type="text"],
        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
        }
        button:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>

    <div class="box">
        <h2>Borang Biodata Pelajar</h2>

        <form action="proses.php" method="POST">
            Nama: <br>
            <input type="text" name="nama" required><br><br>

            No. Matrik: <br>
            <input type="text" name="matrik" required><br><br>

            Kelas: <br>
            <input type="text" name="kelas" required><br><br>

            Jantina: <br>
            <input type="radio" name="jantina" value="Lelaki" required> Lelaki
            <input type="radio" name="jantina" value="Perempuan"> Perempuan<br><br>

            Telefon: <br>
            <input type="text" name="telefon" required><br><br>

            Alamat: <br>
            <textarea name="alamat" rows="3" required></textarea><br><br>

            <button type="submit">Hantar</button>
        </form>
    </div>

</body>
</html>
