<?php
$bintang = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bintang = $_POST["bintang"];
    if (isset($_POST["tambah"])) {
        $bintang++;
    } 
    elseif (isset($_POST["kurang"])) {
        $bintang--;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PRAK304</title>
</head>
<body>
    <?php
    if ($bintang == 0):
    ?>
        <form method="post">
            Jumlah bintang <input type="number" name="bintang" required><br>
            <button type="submit" name="submit">Submit</button>
        </form>

    <?php
    else:
    ?>
        Jumlah bintang <?= $bintang ?><br><br>

        <?php
        $i = 1;

        while ($i <= $bintang) {
            echo "<img src='https://www.freepnglogos.com/uploads/star-png/star-vector-png-transparent-image-pngpix-21.png' width='50px'> ";
            $i++;
        }
        ?>
        
        <br><br>
        <form method="post">
            <input type="hidden" name="bintang" value="<?= $bintang ?>">
            <button type="submit" name="tambah">Tambah</button>
            <button type="submit" name="kurang">Kurang</button>
        </form>
    <?php endif; ?>
</body>
</html>