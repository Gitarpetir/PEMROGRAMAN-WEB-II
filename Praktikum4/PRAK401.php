<?php
$panjang = $lebar = $nilai = "";
$tampil = false;
$error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $panjang = $_POST["panjang"];
    $lebar = $_POST["lebar"];
    $nilai = $_POST["nilai"];
    
    $isi_nilai = explode(" ", $nilai);
    
    if (count($isi_nilai) == ($panjang * $lebar)) {
        $tampil = true;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PRAK401</title>
    <style>
        table { border-collapse: collapse; margin-top: 8px; }
        td { border: 1px solid black; padding: 4px 4px; text-align: center; }
    </style>
</head>
<body>
    <form method="post">
        Panjang: <input type="number" name="panjang" value="<?= $panjang ?>"><br>
        Lebar: <input type="number" name="lebar" value="<?= $lebar ?>"><br>
        Nilai: <input type="text" name="nilai" value="<?= $nilai ?>"><br>
        <input type="submit" value="Cetak">
    </form>

    <?php
    if ($error) {
        echo "<br>Panjang nilai tidak sesuai dengan ukuran matriks";
    } elseif ($tampil) {
        echo "<table>";
        $index = 0;
        for ($i = 0; $i < $panjang; $i++) {
            echo "<tr>";
            for ($j = 0; $j < $lebar; $j++) {
                echo "<td>" . $isi_nilai[$index] . "</td>";
                $index++;
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
</body>
</html>