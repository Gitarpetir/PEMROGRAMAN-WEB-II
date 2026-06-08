<?php
$bawah = "";
$atas = "";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $bawah = $_POST["bawah"];
    $atas = $_POST["atas"];
}
?>

<html>
    <head>
        <title>PRAK303</title>
    </head>
    <body>
        <form method ="post">
            Batas Bawah : <input type = "number" name="bawah" value="<?= $bawah ?>"><br>
            Batas Atas : <input type = "number" name="atas" value="<?= $atas ?>"><br>
            <input type="submit" value="Cetak">
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && $bawah != "" && $atas !=""){
            $i = $bawah;

            do {
                if(($i + 7) % 5 == 0){
                    echo "<img src = 'https://www.freepnglogos.com/uploads/star-png/star-vector-png-transparent-image-pngpix-21.png' width='16px'> ";
            } else {
                echo "$i ";
            } 
        
            $i++;
            
            }while ($i <= $atas);
        }
        ?>
    </body>
</html>