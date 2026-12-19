<!-- //Struktur Kendali
// pegulangan dan pengkondisian

//pengulangan
//ketika kita membuat sebuah blok program tanpa kita harus menulis ulang code nya

//for, while, do while, foreach



//pengkondisian
//if else, if else if, ternary, switch



 -->


<?php
//pengulangan
//fro
//while
//do.. while
//foreach : pengulangan khusus array

//didalam for ada 3 bagian 
// 1. inisialisasi // menentukan variable awal untuk pengulangannya
// 2. kondisi terminasi // untuk meberhentikan pengulangannya
// 3. increment atau decrement // supaya pengulangannya bisa maju atau mundur
// for($i = 0; $i < 5; $i++){
//     echo "Hello World <br>";
// }

// $i = 0; // inisialisasi
// while($i < 5){ // selama kondisinya bernilai true lakukan perulangan
// echo "Hallo Dunia <br>";
// $i++; //increment // jika tanpa increment maka akan terjadi looping tanpa henti
// }



// jika false akan dijalankan dulu 1 kali
// $i = 10;
// do {
// echo "Hai Dunia <br>";
// $i++;
// }while($i < 5)
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 1</title>
    <style>
        .warna-baris {
            background-color: silver;
        }
    </style>
</head>

<body>

    <table border="1" cellpadding="10" cellspacing="0">

        <!-- <?php

                for ($i = 1; $i <= 3; $i++) {
                    echo "<tr>";
                    for ($j = 1; $j <= 5; $j++) {
                        echo "<td>$i, $j</td>";
                    }
                    echo "</tr>";
                }

                ?> -->


        <?php
        for ($i = 1; $i <= 5; $i++) :
        ?>
            <?php if($i % 2 == 1):?>
            <tr class="warna-baris">
                <?php else :?>
                    <tr>
                <?php endif; ?>
                <?php
            for ($j = 1; $j <= 5; $j++) :
                ?>
                    <td><?= "$i,$j"; // <?= sama dengan <?php echo
                        ?></td>
                <?php
            endfor;
                ?>
            </tr>

        <?php
        endfor;
        ?>



        <!--

//: end di gunakan untuk pengganti kurung kurawal di perulangan
// endfor untuk perulangan for
// kurung kurawal untuk if = endif
//kurung kurawal untuk foreach = endforeach

 -->



    </table>

</body>

</html>