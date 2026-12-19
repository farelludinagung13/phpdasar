<!-- Sintax dasar php -->
<?php
// ini adalah komentar satu baris
/* 
Ini adalah
komentar 
banyak baris
*/

// Pertemuan 2 - PHP Dasar
// Sintax PHP

// Standar Output
// echo, print
// print_r untuk mencetak isi array
// var_dump untuk melihat isi variabel
// print_r dan var_dump digunakan untuk debugging

// echo "Farelludin Agung Nugraha";
// print "Farelludin Agung Nugraha";
// print_r ("Farelludin Agung Nugraha");
// var_dump ("Farelludin Agung Nugraha");

// echo dan print sama aja
// print_r bisa juga untuk string tidak harus array
// var_dump bisa memberikan informasi nya

// echo 123;
// echo true; // menampilkan 1
// echo false; // tidak menampilkan apapun
//angka dan boolean tidak perlu tanda kutip

// echo '';
// echo "";
// echo string bisa menggunakan kutip satu dan kutip dua
// untuk php, kutip 2 sadikit lebih sakti daripada kutip 1



// Penulisan sintax php
// 1. php didalam html
// 2. html didalam php

// variabel dan tipe data
// variable cukup gunakan tanda $
// Variable digunakan untuk menampung nilai
// aturan variable
// namanya tidak bolehh diawali dengan angka, tapi boleh mengandung angka
// $nama = "Farelludin Agung Nugraha";
// $1nama = "Farelludin Agung Nugraha"; // ini tidak boleh
// $nama1 "Farelludin"; //ini boleh

// tanda kutip dua lebih bagus karena kita bisa menggunakan konspe interpolasi
//interpolsi digunakan untuk mengecek apakah didalam petik 2 ada , variable atau tidak

// contoh

// $nama = "Farelludin A.N";
// echo "Hallo nama saya $nama"; // interpolasi berhasil

// echo 'Hallo nama saya $nama'; //interpolasinya ga jalan






// Operator
// Aritmatika
// + - * / %
// $x = 10;
// $y = 20;

// echo $x * $y;

// penggabung string / concatenatioin /concat
// .
// $nama_depan = "Farelludin Agung";
// $nama_belakang = "Nugraha";

// echo $nama_depan ." ". $nama_belakang;

// Assigment / penugasan
// =, +=, -=, *=, /=, %=, .=

// $x = 1;
// $x -= 5;
// echo $x;

// $nama = "Farelludin Agung";
// $nama .= " ";
// $nama .= "Nugraha";
// echo $nama;




// Perbandingan
// <, >, <=, >=, ==, !=
// dipake saat kita membuat pengkodisian
// var_dump(1 == "1");

// identitas
// ===, !==
// mengecek tidak hanya nilai nya tapi juga mengecek tipe data nya

// var_dump(1 === "1");



// Logika
// &&, ||, !
//and, or, not

$x = 30;
var_dump($x < 20 || $x % 2 == 0);

?>

<!-- 1. php didalam html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>belajar php</title>
</head>
<body>
    <!-- <h1>Hallo, selamat datang <?php echo $nama;?></h1>
    <p><?php echo "ini adalah paragraf"; ?></p> -->





    <!-- 2. html didalam php -->
    <!-- <?php
echo "<h1>Halo selamat datang Farel</h1>";
    ?> -->


</body>
</html>