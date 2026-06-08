<html>
<body>
    <form method="post">
        Nilai: <input type="text" name="nilai" value="<?= $nilai ?>"><br>
        Dari:<br>
        <input type="radio" name="dari" value="Celcius" <?= ($dari == "Celcius") ? "checked" : "" ?>> Celcius<br>
        <input type="radio" name="dari" value="Fahrenheit" <?= ($dari == "Fahrenheit") ? "checked" : "" ?>> Fahrenheit<br>
        <input type="radio" name="dari" value="Rheamur" <?= ($dari == "Rheamur") ? "checked" : "" ?>> Rheamur<br>
        <input type="radio" name="dari" value="Kelvin" <?= ($dari == "Kelvin") ? "checked" : "" ?>> Kelvin<br>
        Ke:<br>
        <input type="radio" name="ke" value="Celcius" <?= ($ke == "Celcius") ? "checked" : "" ?>> Celcius<br>
        <input type="radio" name="ke" value="Fahrenheit" <?= ($ke == "Fahrenheit") ? "checked" : "" ?>> Fahrenheit<br>
        <input type="radio" name="ke" value="Rheamur" <?= ($ke == "Rheamur") ? "checked" : "" ?>> Rheamur<br>
        <input type="radio" name="ke" value="Kelvin" <?= ($ke == "Kelvin") ? "checked" : "" ?>> Kelvin<br>
        <input type="submit" value="Konversi">
    </form>
    <?php if ($hasil != ""): ?>
        <h2>Hasil Konversi: <?= $hasil ?></h2>
    <?php endif; ?>
</body>
</html>

<?php
$nilai = $dari = $ke = $hasil = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nilai = $_POST['nilai'];
    $dari = $_POST['dari'] ?? '';
    $ke = $_POST['ke'] ?? '';

    if (is_numeric($nilai) && $dari != '' && $ke != '') {
        $suhuCelcius = 0;
        if ($dari == "Celcius") { 
            $suhuCelcius = $nilai; }
        elseif ($dari == "Fahrenheit") { 
            $suhuCelcius = ($nilai - 32) * 5/9; }
        elseif ($dari == "Rheamur") { 
            $suhuCelcius = $nilai * 5/4; }
        elseif ($dari == "Kelvin") { 
            $suhuCelcius = $nilai - 273.15; }

        if ($ke == "Celcius") { 
            $hasil = round($suhuCelcius, 1) . " °C"; }
        elseif ($ke == "Fahrenheit") { 
            $hasil = round(($suhuCelcius * 9/5) + 32, 1) . " °F"; }
        elseif ($ke == "Rheamur") { 
            $hasil = round($suhuCelcius * 4/5, 1) . " °Re"; }
        elseif ($ke == "Kelvin") { 
            $hasil = round($suhuCelcius + 273.15, 1) . " °K"; }
    }
}
?>
