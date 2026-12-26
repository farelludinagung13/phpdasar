<!-- Scope -->
<!-- Variable Loka dan Variabel Global -->
<?php
// Variable Scope / lingkup variabel
// $x = 11;
// function tampilX()
// {
//     global $x;
//     echo $x;
// }

// tampilX();

?>

<!-- Variabel Superglobals -->
<!-- variabel variabel yang sudah dimiliki php dan bisa kita akses dimanapun dan kapanpun di dalam php kita -->
<!-- Ada 7 superglobal yang dimiliki php -->
<!-- $_GET -->
<!-- $_POST -->
<!-- $_REQUEST -->
<!-- $_SESSION -->
<!-- $_COOKIE -->
<!-- $_SERVER -->
<!-- $_ENV -->
<!-- semua variable superglobal ini tipenya adalah array asosisatif -->
<!-- masing masing punya perilaku dan cara kerja yang berbeda -->

<?php
// SUPERGLOBALS
// variable global milik PHP
// merupakan Array Associative
// Array associative itu tidak bisa dicetak menggunakan echo, harus menggunakan var_dump atau print_r
// superglobal tuh artinya kita bisa akses di manapun tanpa di batasi scope
// kita hanya membahas 4 superglobal get,post,session,dan cookie
// get dan post adalah metode request
// hati hati metode request get dengan variabel superglobal $_get, beda, nanti kita lihat perbedaannya
// var_dump($_GET);
// echo "<br><br>";
// var_dump($_POST);
// echo "<br><br>";
// var_dump($_SERVER);
// echo "<br><br>";
// echo $_SERVER["SERVER_NAME"];
?>


<?php
// cara mengisi array get
// $_GET["nama"] = "farel";
// $_GET["nrp"] = "023424";
// var_dump($_GET);

// khhusus get, ada cara lain memasukkan data kedalam nya
// caranya adalah menggunakan string di dalam urlnya atau di alamat websitenya
// caranya adalah di paling akhir url tambahkan tanda tanya, itu maksudnya adalah saya akan masukkan data kedalam halaman ini, masukkannya ke dalam variable $_GET, cara nulisnya kalian bikin pasangan antara key dan value, pisahkan dengan =
// contoh nya
// http://localhost/phpdasar/pertemuan7/latihan1.php?nama=farel
// ini artinya saya bisa mengirimkan data ke halaman ini menggunakan metode request get 
// jadi kalo metode request nya get, datanya akan di kirim di url, lalu data tersebut akan di tangkap oleh variabel super global $_GET
// jadi itu kenapa tadi saya katakan perilakunya beda beda, karena cara ngisinya beda beda
// cara ngisi $_POST ga gini, beda lagi
// sekarang kalo kita mau nambahin data gimana
// var_dump($_GET);

$mahasiswa = [
   [
      "nama" => "Farel",
      "nrp" => "123445",
      "email" => "sgs@fdf.fds",
      "jurusan" => "aff",
      "gambar" => "kucing.jpg"
   ],

   [
      "nama" => "Ludin",
      "nrp" => "432234",
      "email" => "ada@fdf.fds",
      "jurusan" => "bgd",
      "gambar" => "elang.jpg"
   ],
];

// video ke 9 menit 16
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>GET</title>
   <style>
      img {
         width: 100px;
         height: 100px;
         object-fit: cover;
      }
   </style>
</head>

<body>
   <h1>Daftar Mahasiswa</h1>
   <!-- <?php foreach ($mahasiswa as $mhs): ?>
      <ul>
         <li><img src="img/<?= $mhs["gambar"] ?>" alt=""></li>
         <li><?= $mhs["nama"] ?></li>
         <li><?= $mhs["nrp"] ?></li>
      </ul>
   <?php endforeach; ?> -->


   <?php foreach ($mahasiswa as $mhs): ?>
      <li>
         <a href="latihan2.php?nama=<?= $mhs["nama"] ?>&nrp=<?= $mhs["nrp"] ?>&email=<?= $mhs["email"] ?>&jurusan=<?= $mhs["jurusan"] ?>&gambar=<?= $mhs["gambar"] ?>"><?= $mhs["nama"] ?></a>
         <!-- kita ga akan mengirimkan rquest method menggunakan url yang panjang gini, karena url punya batas char, nanti yang kita kirimkan adalah identifier misal id -->
      </li>

      <!-- methode request get adalah metode pengiriman data melalui url dan data tersebut bisa ditangkap oleh variabel superglobal $_GET -->

   <?php endforeach; ?>
</body>

</html>