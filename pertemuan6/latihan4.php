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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Hewan</title>
    <style>
        img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
        }

        ul{
            padding: 16px;
            /* border: 1px solid; */
            width: 250px;
        }

        div {
            /* border: 1px solid; */
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
    </style>
</head>

<body style="background-color: #666; color: #fff;">
    <h1>List Hewan</h1>

    <div class="">
        <?php foreach ($animals as $animal): ?>

            <ul>
                <img src="img/<?= $animal["foto"] ?>" alt="">
                <li>Nama : <?= $animal["nama"] ?></li>
                <li>No : <?= $animal["no"] ?></li>
                <li>Habitat : <?= $animal["habitat"] ?></li>
                <li>Makanan : <?= $animal["makanan"] ?></li>
                <li>Jenis : <?= $animal["jenis"] ?></li>
            </ul>

        <?php endforeach; ?>
    </div>
</body>

</html>