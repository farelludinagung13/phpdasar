<?php
// $mahasiswa = [
//    ["Farel", "12345", "few@sfs.com", "RPL"],
//    ["ludin", "23456", "ffsw@sfs.com", "DKV"],
//    ["agung", "34567", "hyr@sfs.com", "KUL"],
//    ["45678","nug",  "kyu@sfs.com", "TO"],
// ];

// Array Associative
// definisinya sama seperti array numerik, kecuali
// key-nya adalah string yang kita buat sendiri
$mahasiswa = [
   [
      "nama" => "Farel",
      "nrp" => "123445",
      "email" => "sgs@fdf.fds",
      "jurusan" => "aff",
      "gambar" => "1.jpg"
   ],

   [
      "nama" => "Ludin",
      "nrp" => "432234",
      "email" => "ada@fdf.fds",
      "jurusan" => "bgd",
      "gambar" => "2.jpg"
   ],

   [
      "nama" => "Agung",
      "nrp" => "0345345",
      "email" => "gsd@fdf.fds",
      "jurusan" => "gwe",
      "gambar" => "3.jpg"
   ]
   // "tugas" => [1,2,3]],
];

// echo $mahasiswa[2]["tugas"][1];
?>

<!-- kita akan menampilkan data mahasiswa menggunakan list -->
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Daftar Mahasiswa</title>
   <style>
      .foto {
         width: 100px;
         height: 100px;
         object-fit: cover;
         /* Memotong bagian berlebih agar proporsional */
         object-position: center;
         /* Fokus cropping di tengah foto */
      }
   </style>
</head>

<body>
   <h1>Daftar Mahasiswa</h1>
   <?php foreach ($mahasiswa as $mhs): ?>
      <ul>
         <img class="foto" src="img/<?= $mhs["gambar"] ?>" alt="">
         <li>Nama : <?= $mhs["nama"] ?></li>
         <li>NRP : <?= $mhs["nrp"] ?></li>
         <li>Email : <?= $mhs["email"] ?></li>
         <li>Jurusan : <?= $mhs["jurusan"] ?></li>
         <!-- <li>Nilai Tugas : <?= $mhs["tugas"] ?></li> -->
         
      </ul>
   <?php endforeach; ?>
</body>

</html>