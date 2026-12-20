<!-- // User-defined Function
// function yang kita buat sendiri -->

<?php

// untuk membuat fungsi sendiri, fungsi nya harus kita definisi kan terlebih dahulu agar bisa kita panggil


// misal kita membuat fungsi untuk menampilkan selamat datang sesuai waktu kita membuka web dan siapa yang membuka web


// didalam function biasanya mengembalikan nilai, boleh tidak mengembalikan nilai, tapi biasanya mengembalikan nilai, saran saya harus ada return nya

// Bisa memberikan nial default jika tidak ada argumen yang dikirim
function salam($waktu = "Datang", $nama = "Admin")
{
    return "Selamat $waktu, $nama!";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Function</title>
</head>

<body>
    <!-- tanpa mengrim argumen ke parameter akan menampilkan nilai default -->
    <h1><?= salam(); ?></h1>
    <!-- jika mengirim argumen ke paramter akan ditampilkan sesuai argumen -->
    <h1><?= salam("Malam", "Farel"); ?></h1>
</body>

</html>