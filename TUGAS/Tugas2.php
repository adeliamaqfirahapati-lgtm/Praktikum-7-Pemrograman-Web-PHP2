<!DOCTYPE html>
<html>
<head>
    <title>Data Kontak</title>
</head>
<body>
    <h2>Informasi Kontak</h2>
    <?php
    $kontak = array(
        "Nama" => "Adelia Maqfira Hapati",
        "Email" => "adeliamaqfirahapati86@gmail.com",
        "Telepon" => "087842337614"
    );

    foreach ($kontak as $key => $value) {
        echo "<b>$key:</b> $value <br>";
    }
    ?>
</body>
</html>
