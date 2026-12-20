<!-- Array -->
 <!-- array sangat penting karena akan banyak kita gunakan terutama saat berhubungan dengan database  -->

 <?php
// array
// array adalah sebuah variabel yang bisa menampung lebih dari satu nilai

// Variabel yang dapat memiliki banyak nilai

// biasanya kan kita menampung 1 nilai di satu variabel
// $nama = "Farelludin";

// tapi array bisa menampung nilai lebih dari satu, supaya kita mudah mengelola nilainya

// misalnya saya ingin menampung nilai nama nama hari dalam sebuah variabel biasa

$hari1 = "Senin";
$hari2 = "selasa";

// jika nilainya ada sangat banyak maka akan sangat repot jika harus membuat 1 variable dan 1 nilai mangkanya kita membutuhkan array

// cara buat array
// ada dua cara membuat array di dalam php

// ada cara lama sebelum versi 5.4 dan cara yang baru

// membuat array
// cara lama
$hari = array("Senin", "Selasa", "Rabu");

// nilai di dalam array disebut dengan elemen
// Gunakan "" untuk menuliskan string
// dan gunakan ,koma untuk memisahkan antara elemen



// Cara baru
$bulan = ["Jan", "Feb", "Mar"];
// elemen pada array boleh beda tipe data

// misal
$arr1 = [123,"senin", true];




// Cara menampilkan array ke layar
// Menampilkan Array berbedan dengan menampilkan variabel, tidak bisa echo seperti biasanya

// echo itu tidak bisa mencetak array



// menampilkan array
// var_dump() / print_r()

// var_dump($hari);
// echo "<br>";
// echo "<br>";
// print_r($bulan);
// echo "<br>";
// echo "<br>";


// tiap tiap elemen pada array adalah index yang dimulai dari nol

// array adalah pasangan antara key dan value
// key-nya adalah index, yang dimulai dari 0

// var_dump menampilkan index dan tipe data dan elemennya

// print_r lebih ringkas hanya menampilkan index dan elemennya






// jika ingin menampilkan satu elemen aja
// ini baru kita bisa menggunakan echo dengan syarat menambahkan index nya

// menampilkan 1 elemen pada array
// echo $arr1[0];
// echo "<br>";
// echo "<br>";
// echo $bulan[2];





// Cara menambahkan elemen baru pada array sudah kita buat sebelumnya
var_dump($hari);
$hari[] = "Kamis";
$hari[] = "Jum'at";
echo "<br><br>";
var_dump($hari);
echo "<br><br>";
echo $hari[3];
echo "<br><br>";
echo $hari[4];





 ?>