<?php
// Variabel Biodata
$nama = "Raihan Badavi";
$npm = "202433500303";
$kelas = "R4F";

// Variabel Berat & Tinggi
$berat_badan = 52; // dalam kg
$tinggi_badan = 170; // dalam cm

// Konversi tinggi ke meter
$tinggi_meter = $tinggi_badan / 100;

// Hitung BMI
$bmi = $berat_badan / ($tinggi_meter * $tinggi_meter);

// Konstanta
define("KOTA_DOMISILI", "Jakarta");
define("TAHUN_LAHIR", 2006);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Diri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .item {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
        }
        .bmi {
            margin-top: 15px;
            padding: 10px;
            background-color: #e3f2fd;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Biodata Diri</h2>

    <div class="item"><span class="label">Nama:</span> <?php echo $nama; ?></div>
    <div class="item"><span class="label">NPM:</span> <?php echo $npm; ?></div>
    <div class="item"><span class="label">Kelas:</span> <?php echo $kelas; ?></div>

    <div class="item"><span class="label">Kota Domisili:</span> <?php echo KOTA_DOMISILI; ?></div>
    <div class="item"><span class="label">Tahun Lahir:</span> <?php echo TAHUN_LAHIR; ?></div>

    <div class="item"><span class="label">Berat Badan:</span> <?php echo $berat_badan; ?> kg</div>
    <div class="item"><span class="label">Tinggi Badan:</span> <?php echo $tinggi_badan; ?> cm</div>

    <div class="bmi">
        <span class="label">Nilai BMI:</span> <?php echo round($bmi, 2); ?>
    </div>
</div>

</body>
</html>