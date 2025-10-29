<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Tugas</title>
</head>
<body>
<h2>Kalkulator Sederhana</h2>
<form method="POST" action="">
    Bilangan 1: <input type="number" name="bilangan1" required><br><br>
    Bilangan 2: <input type="number" name="bilangan2" required><br><br>
        <input type="submit" name="tambah" value="Penjumlahan">
        <input type="submit" name="kurang" value="Pengurangan">
        <input type="submit" name="kali" value="Perkalian">
        <input type="submit" name="bagi" value="Pembagian">
</form>

    <h3>Hasil perhitungan:</h3>

    <?php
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
        if ($b != 0) {
            return $a / $b;
        } else {
            return "Tidak dapat dibagi oleh 0";
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = $_POST["bilangan1"];
        $b = $_POST["bilangan2"];

        if (isset($_POST["tambah"])) {
            $hasil = tambah($a, $b);
            echo "$a + $b = <b>$hasil</b>";
        } elseif (isset($_POST["kurang"])) {
            $hasil = kurang($a, $b);
            echo "$a - $b = <b>$hasil</b>";
        } elseif (isset($_POST["kali"])) {
            $hasil = kali($a, $b);
            echo "$a * $b = <b>$hasil</b>";
        } elseif (isset($_POST["bagi"])) {
            $hasil = bagi($a, $b);
            echo "$a / $b = <b>$hasil</b>";
        }
    }
    ?>
</body>
</html>
