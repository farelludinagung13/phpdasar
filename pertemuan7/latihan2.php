<?php 
// Vid 9 menit 32


// cek apakah tidak ada data di $_GET
// isset itu untuk mengecek apakah sebuah variabel itu udah pernah dibikin atau belum
// error itu terjadi karena $_GET dengan key nama, itu belum pernah dibikin, tapi udah berusaha di cetak, makanya error
//  isset($_GET["nama"]), artinya apakah udah pernah di bikin atau belum
// !isset($_GET["nama"]), artinya belum dibikin, jadi jika belum di bikin maka kita lakukan sesuatu, kita paksa usernya untuk berpindah dari latihan2 ke latihan1
// itu yang disebut engan redirect
// memindahkan usernya dari sebuah halaman ke halaman lain
// caranya kalian gunakan function yang namanya header yang diisi dengan Location: halaman yang dituju lalu akhiri dengan exit supaya script di bawahnya tidak dieksekusi
// jadi artinya jika $_GET["nama"] belum di set makan paksa user untuk berpindah
if(!isset($_GET["nama"])){
    // Redirect
header("Location: latihan1.php");
exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
    <style>
        img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <ul>
        <li><img src="img/<?= $_GET["gambar"] ?>" alt=""></li>
        <!-- nama diambil dari key yang dikirimkan -->
        <!-- lihat di url nya, datanya udah di kirim menggunakan request method get, dan ditangkap oleh variable seperglobal $_GET -->
        <li><?= $_GET["nama"] ?></li>
        <li><?= $_GET["nrp"] ?></li>
        <li><?= $_GET["email"] ?></li>
        <li><?= $_GET["jurusan"] ?></li>
    </ul>

    <a href="latihan1.php">Kembali ke daftar mahasiswa</a>

    <!-- jika kita langsung pindah ke latihan2 dengan mengubah urlnya menjadi latihan2.php tanpa mengirim data, maka akan error karena di latihan2 kita langsung mencetak isi dari variabel superglobal get mencetak gambar, mencetak nama, mencetak npr.... dengan asumsi datanya udah ada di url, jadi kalo kita tidak mengirimkan datanya url, makan akan error karena dia berusaha mencetak sesuatu yang tidak ada pasti error-->
    <!-- cara mengatasinya gimana? -->
    <!-- gimana caranya user yang mencoba masuk ke latihan2, itu ga boleh mengetikkan langsung di url, tapi harus lewat link dari latihan 1 -->
    <!-- cara nya kita cegat dulu, di atas kita cek dulu -->

</body>

</html>