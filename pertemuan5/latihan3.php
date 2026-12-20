<?php
// misalnya kita membuat sebuah data, misalnya mahasiswa, nanti kita cek dulu biasanya seorang mahasiswa itu punya data apa aja, kita ambil yang simpel, misalnya dia punya nama, nrp, jurusan, email, kita ambil 4 dulu aja yang sederhana

// $mahasiswa = ["Farelludin", "2401234", "RPL", "farel@mail.com"];


// bagaimana jika mahasiswa nya lebih dari satu, tidak mungkin kita akan membuat banyak array kan

// ini nanti kita akan membuat namanya array multi dimensi atau array di dalam array







$mahasiswa = [
    
["Farelludin", "2401234", "RPL", "farel@mail.com"],
["Agung", "2391293", "TKJ", "agungg@mail.com"],
["Nugraha", "8193903", "TO", "nugraha@mail.com"]

];

// jika kita membuat seperti ini, urutan elemennya tidak boleh salah, jadi kalo kalian menulis NRP dulu padahal seharusnya Nama dulu, maka php tidak menganggapnya eror karena tidak kesalahan sintax di dalamnya, kita sebagai manusia yang tau kalau itu salah
// php tidak peduli isi elemennya apa, karena php nya tidak tau kalau 312149 itu adalah nrp dan farel adalah nama, jadi dia biarkan aja tampil

// kalau kita menggunakan teknik ini kita ga bisa ngasi tau bahwa data ini namanya apa

// karena array yang kita buat ini array numerik
// Array numerik adalah array yang index nya angka


// untuk menghindari masalah seperti ini array nya harus kita perbaiki caranya kita mengubah array nya bukan lagi array numerik tapi nama nya array assosiatif yang dimana index nya bukan lagi angka tapi index nya adalah string yang kita buat sendiri untuk mengasosiasikan ke nilai yang ada di dalam array nya

// namanya juga kan array asosiatif, index nya berasosiasi dengan nilainya

// dan itu akan kita pelajari di vide berikutnya

?>

<!-- bagaimana kita menampilkan data ini ke halaman web -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body>

<h1>Daftar Mahasiswa</h1>
<?php foreach($mahasiswa as $m): ?>
<ul>
    <li>Nama : <?= $m[0] ?></li>
    <li>NRP : <?= $m[1] ?></li>
    <li>Jurusan : <?= $m[2] ?></li>
    <li>Email : <?= $m[3] ?></li>
</ul>

<?php endforeach; ?>


    
</body>
</html>