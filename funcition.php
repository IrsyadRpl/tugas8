<?php
// function-kalkulator.php

// Fungsi operasi dasar
function tambah($a, $b) {
    return $a + $b;
}

function kurang($a, $b) {
    return $a - $b;
}

function kali($a, $b) {
    return $a * $b;
}

function bagi($a, $b) {
    if ($b == 0) {
        return "Tidak bisa dibagi dengan nol!";
    }
    return $a / $b;
}

// Jika form dikirim
$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST["angka1"];
    $angka2 = $_POST["angka2"];
    $operasi = $_POST["operasi"];

    switch ($operasi) {
        case "tambah":
            $hasil = tambah($angka1, $angka2);
            break;
        case "kurang":
            $hasil = kurang($angka1, $angka2);
            break;
        case "kali":
            $hasil = kali($angka1, $angka2);
            break;
        case "bagi":
            $hasil = bagi($angka1, $angka2);
            break;
        default:
            $hasil = "Operasi tidak dikenali!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Function PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .kalkulator {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 300px;
        }
        h2 { text-align: center; }
        input, select, button {
            width: 100%;
            margin-top: 10px;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .hasil {
            margin-top: 15px;
            font-weight: bold;
            text-align: center;
            color: #333;
        }
    </style>
</head>
<body>
<div class="kalkulator">
    <h2>Kalkulator PHP (Function)</h2>
    <form method="POST" action="">
        <input type="number" name="angka1" placeholder="Angka pertama" required>
        <input type="number" name="angka2" placeholder="Angka kedua" required>
        <select name="operasi" required>
            <option value="">-- Pilih Operasi --</option>
            <option value="tambah">Tambah (+)</option>
            <option value="kurang">Kurang (-)</option>
            <option value="kali">Kali (×)</option>
            <option value="bagi">Bagi (÷)</option>
        </select>
        <button type="submit">Hitung</button>
    </form>

    <?php if ($hasil !== ""): ?>
        <div class="hasil">Hasil: <?= $hasil; ?></div>
    <?php endif; ?>
</div>
</body>
</html>
