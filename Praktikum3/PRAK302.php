<?php

$tinggi = "";
$alamat = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $tinggi = $_POST["tinggi"];
    $alamat = $_POST["alamat"];
}
?>

<html>
    <head>
        <title>PRAK302</title>
    </head>
    <body>
        <form method="post">
        Tinggi: <input type="number" name="tinggi" value="<?= $tinggi ?>">
        <br>
        Alamat Gambar: <input type="text" name="alamat" value="<?= $alamat ?>">
        <br>
        <input type="submit" value="Cetak">
    </form>
    </body>
</html>

<?php
if (!empty($tinggi) && !empty($alamat)) {
    $baris = 1;

    while($baris <= $tinggi) {
        $spasi = 1;

        while ($spasi < $baris) {
                echo "<img src='$alamat' width='20' style='visibility:hidden;'>";
                $spasi++;
            }
            
            $bintang = $tinggi;
            while ($bintang >= $baris) {
                echo "<img src='$alamat' width='20'>";
                $bintang--;
            }
            
            echo "<br>";
            $baris++;
    }
}
?>