<?php
$nilai = $hasil = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nilai = $_POST['nilai'];

    if ($nilai == "" || !is_numeric($nilai) || $nilai < 0) {
        $hasil = "Input tidak valid";
    } elseif ($nilai == 0) {
        $hasil = "Nol";
    } elseif ($nilai >= 1 && $nilai < 10) {
        $hasil = "Satuan";
    } elseif ($nilai >= 11 && $nilai < 20) {
        $hasil = "Belasan";
    } elseif ($nilai == 10 || ($nilai >= 20 && $nilai < 100)) {
        $hasil = "Puluhan";
    } elseif ($nilai >= 100 && $nilai < 1000) {
        $hasil = "Ratusan";
    } elseif ($nilai >= 1000) {
        $hasil = "Anda Menginput Melebihi Limit Bilangan";
    }
}
?>

<html>
<body>
    <form method="post">
        Nilai: <input type="text" name="nilai" value="<?= $nilai ?>"><br>
        <input type="submit" value="Konversi">
    </form>
    <?php if ($hasil != ""): ?>
        <h2>Hasil: <?= $hasil ?></h2>
    <?php endif; ?>
</body>
</html>