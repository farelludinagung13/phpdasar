<!-- Assosciative Array -->
 <?php
// sebelum masuk ke asosiativ array kita review dulu materi array yang sebelumnya


// Array
// Membuat Array
// Cara Lama
$arr1 = array("cara","lama");
// Cara Baru
$arr2 = ["Cara", "Baru"];
// Membuat Array yang tipe data nya beda beda
$arr3 = [123, "cara baru", true];
// Menampilkan Array
// versi debugging
var_dump($arr1);
echo "<br><br>";
print_r($arr2);
echo "<br><br>";
// menampilkan 1 elemen pada array
// echo tidak bisa di gunakan untuk mencetak array tapi hanya bisa untuk mencetak elemen array nya
// echo $arr1; // jika ini di jalankan, akan muncul pesan notice, bukan error, karena kalo error baris kode setelah error tidak akan di jalankan dan kalo ini notice baris selanjutnya akan tetap di jalankan
echo $arr1[0];
echo "<br><br>";
echo $arr2[1];
echo "<br><br>";
echo $arr3[0];
echo "<br><br>";
// Menampilkan array menggunakan perulangan



 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 1</title>
    <style>
        .kotak{
            width: 30px;
            height: 30px;
            line-height: 30px;
            text-align: center;
            padding: 5px;
            font-size: 25px;
            font-style: italic;
            margin: 3px;
            background-color: silver;
            float: left;
            transition: 0.5s;
        }
        .clear{
            clear: both;
        }

        .kotak:hover{
            transform: rotate(360deg);
            border-radius: 50%;
        }
    </style>
 </head>
 <body>

<?php
$nomor = [1,2,3,4,5,6,7,8,9,10];
$huruf = ["a","b","c","d","e","f","g","h","i","j"];

// Array multi dimensi / array di dalam array
$mboh = [
    ["c","b","c"],
    ["d","e","f"],
    ["g","h","i","j"],
    [1,2,3,4,5],
    [6,7,8,9,10]
    ];

    // bagaimana cara mencetak 1 elemen saja
    echo $mboh[1][1];

    echo "<br><br>";
?>

    <?php for($i = 0; $i < count($nomor); $i++): ?>
<div class="kotak"><?= $i ?></div>
    <?php endfor; ?>
<div class="clear"></div>
    <?php foreach($huruf as $h): ?>
<div class="kotak"><?= $h; ?></div>
    <?php endforeach; ?>

<?php foreach($mboh as $mbh): ?>
    <div class="clear"></div>
    <?php foreach($mbh as $m): ?>
    <div class="kotak"><?= $m; ?></div>
    <?php endforeach; ?>
    
<?php endforeach; ?>
    
 </body>
 </html>