<html>
<body>
    <form method="post">
        Nama: 1 <input type="text" name="nama1" value="<?= $nama1 ?>"><br>
        Nama: 2 <input type="text" name="nama2" value="<?= $nama2 ?>"><br>
        Nama: 3 <input type="text" name="nama3" value="<?= $nama3 ?>"><br>
        <input type="submit" value="Urutkan">
    </form>
    
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <br><b>Output</b><br>
        <?= $hasil1 ?><br>
        <?= $hasil2 ?><br>
        <?= $hasil3 ?><br>
    <?php endif; ?>
</body>
</html>

<?php
$nama1 = $nama2 = $nama3 = "";
$hasil1 = $hasil2 = $hasil3 = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama1 = $_POST['nama1'];
    $nama2 = $_POST['nama2'];
    $nama3 = $_POST['nama3'];

    $hasil1 = $nama1;
    $hasil2 = $nama2;
    $hasil3 = $nama3;

    if ($hasil1 > $hasil2) { $temp = $hasil1; $hasil1 = $hasil2; $hasil2 = $temp; }
    if ($hasil2 > $hasil3) { $temp = $hasil2; $hasil2 = $hasil3; $hasil3 = $temp; }
    if ($hasil1 > $hasil2) { $temp = $hasil1; $hasil1 = $hasil2; $hasil2 = $temp; }
}
?>

