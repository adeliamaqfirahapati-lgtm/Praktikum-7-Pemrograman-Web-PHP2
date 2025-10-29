<!DOCTYPE html>
<html>
<head>
    <title>Hasil Input</title>
</head>
<body>
    <h2>Hasil Perhitungan</h2>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $kalimat = $_POST["kalimat"];
        $jumlah = strlen($kalimat);

        echo "Kalimat yang Anda masukkan: <b>$kalimat</b><br>";
        echo "Jumlah karakter: <b>$jumlah</b>";
    }
    ?>
</body>
</html>
