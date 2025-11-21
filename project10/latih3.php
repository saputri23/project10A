<!DOCTYPE html>
<html>
<head>
    <title>Test Penyisipan PHP Pada HTML</title>
</head>
<body>
    <br>Kapal Asing, Silahkan Identifikasi Diri Anda!</br>   
    <?php
        //Berikut ini adalah inisiasi beberapa variabel
        $namad = "Bejo";
        $namat = "Noto";
        $namab = "Nogoro";
    ?>
    <b>Ini adalah kapal federasi planet USS Enterprise</b>
    <?php
        print("Saya $namad, $namat, $namab, kapten kapal");
        echo "<br>";
        echo "Saya $namad, $namat, $namab";
    ?>
    <h3> SAPUTRI ALN </h3>
    <h3> A12.2024.07222 </h3>
</body>
    <!-- print untuk satu variabel -->
    1. tag <b> dibuka di luar PHP, tetapi ditutup di dalam PHP membuat HTML jadi tidak rapi
    . output nama tidak ada spasi
    3. PHPnya tidak bisa diproses karena dibuka tanpa server 
</html>