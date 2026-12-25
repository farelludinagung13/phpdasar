<!-- List Of Animals -->
<?php
$animals = [
    [
        "no" => "1",
        "foto" => "kucing.jpg",
        "nama" => "Kucing",
        "habitat" => "Darat",
        "makanan" => "Karnivora",
        "jenis" => "Mamalia"
    ],
    [
        "no" => "2",
        "foto" => "lele.jpg",
        "nama" => "Lele",
        "habitat" => "Air tawar",
        "makanan" => "Omnivora",
        "jenis" => "Pisces"
    ],
    [
        "no" => "3",
        "foto" => "elang.jpg",
        "nama" => "Elang Jawa",
        "habitat" => "Hutan pegunungan",
        "makanan" => "Karnivora",
        "jenis" => "Aves"
    ],
    [
        "no" => "4",
        "foto" => "komodo.jpg",
        "nama" => "Komodo",
        "habitat" => "Padang rumput dan hutan kering",
        "makanan" => "Karnivora",
        "jenis" => "Reptilia"
    ],
    [
        "no" => "5",
        "foto" => "katak.webp",
        "nama" => "Katak Pohon",
        "habitat" => "Hutan lembap dan sekitar air",
        "makanan" => "Insektivora",
        "jenis" => "Amphibia"
    ],
    [
        "no" => "6",
        "foto" => "kambing.jpg",
        "nama" => "Kambing",
        "habitat" => "Padang rumput dan perbukitan",
        "makanan" => "Herbivora",
        "jenis" => "Mamalia"
    ]
];
?>

<!-- Tampilan -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Hewan</title>
    <style>
        .foto {
            width: 100px;
            height: 100px;
            object-fit: cover;
            object-position: center;
        }

        th, td{
             border: 1px solid;
        }
    </style>
</head>

<body style="background-color: #000; color: #fff;">
    <table style="border: 1px solid;">
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 18%;">Gambar</th>
            <th style="width: 17%;">Nama</th>
            <th style="width: 20%;">Habitat</th>
            <th style="width: 22%;">Makanan</th>
            <th style="width: 18%;">Jenis</th>
        </tr>
        <?php foreach($animals as $animal): ?>
        <tr>
            <td style="text-align: center"><?= $animal["no"] ?></td>
            <td style="text-align: center"><img class="foto" src="img/<?= $animal["foto"] ?>" alt=""></td>
            <td style="text-align: center"><?= $animal["nama"] ?></td>
            <td style="text-align: center"><?= $animal["habitat"] ?></td>
            <td style="text-align: center"><?= $animal["makanan"] ?></td>
            <td style="text-align: center"><?= $animal["jenis"] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>