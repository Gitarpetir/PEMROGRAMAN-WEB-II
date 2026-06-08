<html>
<head>
    <style> .error { color: red; } </style>
</head>
<body>
    <form method="post">
        Nama: <input type="text" name="nama" value="<?= $nama ?>">
        <span class="error">* <?= $errorNama ?></span><br>

        Nim: <input type="text" name="nim" value="<?= $nim ?>">
        <span class="error">* <?= $errorNim ?></span><br>

        Jenis Kelamin: <span class="error">* <?= $errorJk ?></span><br>
        <input type="radio" name="jk" value="Laki-Laki" <?= ($jk == "Laki-Laki") ? "checked" : "" ?>> Laki-Laki<br>
        <input type="radio" name="jk" value="Perempuan" <?= ($jk == "Perempuan") ? "checked" : "" ?>> Perempuan<br>
        <input type="submit" value="Submit">
    </form>

    <?php if ($isValid): ?>
        <br><b>Output:</b><br>
        <?= $nama ?><br>
        <?= $nim ?><br>
        <?= $jk ?><br>
    <?php endif; ?>
</body>
</html>
<?php
$errorNama = $errorNim = $errorJk = "";
$nama = $nim = $jk = "";
$isValid = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["nama"])) {
        $errorNama = "nama tidak boleh kosong";
    } else {
        $nama = $_POST["nama"];
    }

    if (empty($_POST["nim"])) {
        $errorNim = "nim tidak boleh kosong";
    } else {
        $nim = $_POST["nim"];
    }

    if (empty($_POST["jk"])) {
        $errorJk = "jenis kelamin tidak boleh kosong";
    } else {
        $jk = $_POST["jk"];
    }

    if (!empty($nama) && !empty($nim) && !empty($jk)) {
        $isValid = true;
    }
}
?>
