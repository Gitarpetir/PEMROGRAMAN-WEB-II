<?php

$jumlah_peserta = "";

if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $jumlah_peserta = $_POST["jumlah_peserta"];
}
?>

<html>
    <head>
        <title>PRAK301</title>
    </head>
    <body>
        <form method="post">
            Jumlah Peserta: <input type="number" name="jumlah_peserta" value="<?= $jumlah_peserta ?>">
            <br>
            <input type="submit" value="Cetak">
        </form>

        <?php
        if($_SERVER ["REQUEST_METHOD"] == "POST" && !empty($jumlah_peserta)){
            $i = 1;

            while ( $i <= $jumlah_peserta ){
                $warna = ($i % 2 == 0) ? "green" : "red";
                echo "<h3 style='color: $warna;'>Peserta ke-$i</h3>";
                $i++;
                }
        }
        ?>
    </body>
</html>