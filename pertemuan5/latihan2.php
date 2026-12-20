<!-- sekarang kita akan mencoba untuk menampilkan elemen elemen pada array dengan cara yang benar,
 tidak menggunakan var_dump dan print_r, karena kedua hal ini digunakan untuk menampilkan aray pada proses debug atau untuk developernya kalau ingin tau isi array nya seperti apa, bukan untuk user-->

 <!-- untuk menampilkan elemen array ke user kita harus menggunakan pengulangan pada array -->

 <?php
// melakukan pengulangan pada array
// bisa menggunakan for biasa atau pengulangan khusus untuk array yaitu foreach

$angka = [1,23,45,67,89,123,435];


 ?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2</title>
    <style>
        .kotak{
            width: 50px;
            height: 50px;
            background-color: salmon;
            text-align: center;
            /* supaya tulisannya benar benar ada di tengah */
            line-height: 50px; 
            margin: 3px;
            /* agar divnya kesamping tidak kebawah */
            float: left;
        }

        .clear {
            clear :both;
        }
    </style>
</head>
<body>




<!-- Cara Pertama for -->

<?php for($i = 0; $i < count($angka); $i++){ ?>

    <div class="kotak"><?= $angka[$i]; ?></div>

<?php } ?>





<!-- Cara kedua foreach -->

<div class="clear"></div>

<!-- foreach artinya untuk setiap elemen yang ada di dalam array lakukan sesuatu -->

<!-- $angka itu adalah array dan kemudian kita akan melaukan looping untuk tiap tiap elemen di dalam nya, jadi kita ngambil satu elemen, tampilkan, ambil lagi, tampilkan, dan pada saat kita ambil satu elemen, elemen ini harus kita simpan dulu ke dalam sebuah variabel, jadi di ambil simpan ke variabel, lalu tampilkan -->

<!-- jadi kita buat variabelnya setelah as ini apa, misalnya variable baru nya kita kasih nam $a -->

<!-- nama variabel nya bebas, tapi dia merepresentasikan satu elemen dari elemen elemen yang ada pada array $angka -->

<!-- misalkan kita nonton tutorial bahasa inggris ini akan lebih gampang -->

<!-- karena kalo di dalam bahasa inggris kita hanya memikirkan array itu kita tulis biasanya dalam bentuk jamak dan as ini kita tulis dalam bentuk singularnya -->

<!-- misalnya gini kita menulis array dengan nama $books kan books itu adalah sebuah array yang berisi banyak buku kan makanya kalau array ditulisnya jamak -->

<!-- dan as itu bentuk singular nya jadi $book -->

<!-- makanya pake bahasa ingris itu gampang karena bahasa ingris punya plurel dan singular -->

<!-- kalo misalkan mahasiswa $students as student -->

<!-- kita indonesia menggunakan variabel lain aja lah -->
 <!-- kembali ke tadi -->
  <!-- jadi yang kita gunakan ke dalam looping nya adalah yang $a ini -->

  <!-- lebih gampangkan, kita tidak perlu mikirin mau diulang berapa kali, ga perlu hitung elemen array nya berapa, semua udah dilakukan oleh foreach ini -->


<?php foreach($angka as $a){ ?>
<div class="kotak">
<?= $a; ?>
</div>
<?php } ?>

<div class="clear"></div>

<!-- ganti kurung kurawal dengan gaya penulisan templating : dan endforeach; -->


<?php foreach($angka as $ang): ?>
<div class="kotak">
    <?= $ang; ?>
</div>
    <?php endforeach; ?>

</body>
</html>