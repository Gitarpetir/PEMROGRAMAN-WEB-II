<?php
$input = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = $_POST["kata"];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PRAK305</title>
</head>
<body>
    <form method="post">
        <input type="text" name="kata" value="<?= $input ?>">
        <input type="submit" name="submit" value="submit">
    </form>
    <br>

    <?php
    if (isset($_POST["submit"]) && $input != "") {
        echo "<b>Input:</b><br>";
        echo "$input<br><br>";
        echo "<b>Output:</b><br>";
        $panjang = strlen($input);
        
        for ($i = 0; $i < $panjang; $i++) {
            for ($j = 1; $j <= $panjang; $j++) {
                if ($j == 1) {
                    echo strtoupper($input[$i]);
                } 
                else {
                    echo strtolower($input[$i]);
                }
            }
        }
    }
    ?>
</body>
</html>