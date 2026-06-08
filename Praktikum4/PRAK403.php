<?php
$mahasiswa = [
    [
        "no" => 1,
        "nama" => "Ridho",
        "mk" => [
            ["nama_mk" => "Pemrograman I", "sks" => 2],
            ["nama_mk" => "Praktikum Pemrograman I", "sks" => 1],
            ["nama_mk" => "Pengantar Lingkungan Lahan Basah", "sks" => 2],
            ["nama_mk" => "Arsitektur Komputer", "sks" => 3]
        ]
    ],
    [
        "no" => 2,
        "nama" => "Ratna",
        "mk" => [
            ["nama_mk" => "Basis Data I", "sks" => 2],
            ["nama_mk" => "Praktikum Basis Data I", "sks" => 1],
            ["nama_mk" => "Kalkulus", "sks" => 3]
        ]
    ],
    [
        "no" => 3,
        "nama" => "Tono",
        "mk" => [
            ["nama_mk" => "Rekayasa Perangkat Lunak", "sks" => 3],
            ["nama_mk" => "Analisis dan Perancangan Sistem", "sks" => 3],
            ["nama_mk" => "Komputasi Awan", "sks" => 3],
            ["nama_mk" => "Kecerdasan Bisnis", "sks" => 3]
        ]
    ]
];

for ($i = 0; $i < count($mahasiswa); $i++) {
    $total_sks = 0;
    foreach ($mahasiswa[$i]["mk"] as $mk) {
        $total_sks += $mk["sks"];
    }
    $mahasiswa[$i]["total"] = $total_sks;
    
    if ($total_sks < 7) {
        $mahasiswa[$i]["keterangan"] = "Revisi KRS";
    } else {
        $mahasiswa[$i]["keterangan"] = "Tidak Revisi";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PRAK403</title>
    <style>
        table {
            border-collapse: collapse;
            width: 550px;
        }
        th, td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #d9d9d9;
        }
        .revisi {
            background-color: #ff0000;
        }
        .tidak-revisi {
            background-color: #00b050;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Mata Kuliah diambil</th>
            <th>SKS</th>
            <th>Total SKS</th>
            <th>Keterangan</th>
        </tr>
        <?php foreach ($mahasiswa as $mhs) : ?>
            <?php 
            $jml_mk = count($mhs["mk"]);
            for ($i = 0; $i < $jml_mk; $i++) : 
            ?>
                <tr>
                    <?php if ($i == 0) : ?>
                        <td><?= $mhs["no"] ?></td>
                        <td><?= $mhs["nama"] ?></td>
                        <td><?= $mhs["mk"][$i]["nama_mk"] ?></td>
                        <td><?= $mhs["mk"][$i]["sks"] ?></td>
                        <td><?= $mhs["total"] ?></td>
                        
                        <?php if ($mhs["keterangan"] == "Revisi KRS") : ?>
                            <td class="revisi"><?= $mhs["keterangan"] ?></td>
                        <?php else : ?>
                            <td class="tidak-revisi"><?= $mhs["keterangan"] ?></td>
                        <?php endif; ?>
                        
                    <?php else : ?>
                        <td></td>
                        <td></td>
                        <td><?= $mhs["mk"][$i]["nama_mk"] ?></td>
                        <td><?= $mhs["mk"][$i]["sks"] ?></td>
                        <td></td>
                        <td></td>
                    <?php endif; ?>
                </tr>
            <?php endfor; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>