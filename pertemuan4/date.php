<!-- Function -->
<!-- Function singkatnya adalah potongan program atau baris baris kode yang kita buat untuk mempermudah kita pada saat memprogram -->
<!-- kode program tadi bisa kita kasih nama lalu kita panggil berulang ulang, itulah kelebihan dari function -->
<!-- didalam php ada 2 jenis function -->
<!-- 1. Built-in Function atau fungsi yang sudah disediakan oleh php -->
<!-- php terkenal memiliki buil-iin function yang sangat banyak -->

<!-- 2. User-Defined Function -->
<!-- Fungsi yang kita bikin sendiri -->

<!-- untuk melihat semua built-in function kunjungi situs -->
<!-- php.net/manual/en/funcref.php -->


<!-- Bulit-in Function -->
<!-- Fungsi Tanggal dan Waktu -->
<!-- Date / Time -->
<!-- 1. time() -->
<!-- 2. date() -->
<!-- 3. mktime() : make time -->
<!-- 4. strtotime() : string to time -->


<?php
// Date
// Untuk menampilkan tanggal dengan format tertentu
// date harus menggunakan minimal 1 parameter
// echo date("l, d-M-Y");
// "l" : artinya tampilkan harinya saja
// "d" : artinya tampilkan tanggal
// "M" : M besar artinya tampilkan nama bulan
// "m" : m kecil artinya tampilkan angka bulan
// "Y" : menampilkan tahun
// "l, d-M-Y" : menampilkan hari tanggal bulan tahun

// format nya masih banyak lagi, silakan cek di website manualnya





// Time
// tidak harus menggunakan parameter
// jika tanpa parameter, menampilkan detik

// UNIX Timestamp / EPOCH time
// asalmula waktu di komputer
// detik yang sudah berlalu sejak 1 januari 1970
// bisa untuk menentukan waktu diskon
// echo time();

// cara mengetahui hari di x hari kedepan
// echo date("l", time()+60*60*24*20);
// 60*60 : 1 jam
// 60*60*24 : 1 hari


// cara mengetahui hari di x hari kebelakang
// echo date("l", time()-60*60*24*20);

// echo date("l, d M Y", time()-60*60*24*100);


// cara mengetahui kalian lahir hari apa
// kita bisa menggunakan fungsi mktime
// mktime
// untuk membuat sendiri detik dari 1 januari 1970 sampai detik yang kalian inginkan

// parameternya ada 6
// mktime(0,0,0,0,0,0)
// urutan dari 0 pertama
// jam, menit, detik, bulan, tanggal, tahun

// jika kita ingin simpan tahun saya
// echo mktime(0,0,0,1,24,2008);
// hasilnya ada lah detik yang sudah berlalu dari 1 januari 1970

// supaya kita tahu hari itu hari apa
// echo date("l", mktime(0,0,0,1,24,2008));







// strtotime
// ini kebalikannya, kita masukin format tanggal yang keluar detik
// kalau strtotime kita masukin yang string
// echo date("l", strtotime("24 jan 2008"));





// beberapa built-in function yang sering dugunakan

// yang berhubungan dengan string
// 1. strlen(); : untuk menghitung panjang/length dari sebuah string
// 2. strcmp(); : untuk membandingkan 2 buah string
// 3. explode(); : untuk memecah sebuah string menjadi array, nanti di pake ketika kita mau mengambil nama sebuah file misalnya. 
// nama file kan ada, nama file, kemudian titik, lalu ekstensi nya, dan nanti kita bisa pecah itu file nama dan ekstensinya
// 4. htmlspecialchars(); : function khusus untuk menjaga kita dari orang yang iseng masuk ke website kita, misalnya hacker





//  Utility : Fungsi bantuan yang nanti banyak kita pakai

//1. var_dump(); : ini adalah sebuah fungsi untuk kita mencetak sebuah variabel, array, object

// 2. isset() : digunakan apakah kita sudah pernah membuat sebuah variabel atau belum, isset ini akan menghasilkan nilai boolean, true atau false, ketika kita belum pernah membuat variable maka isset akan menghasilkan false

// 3. empty() : apakah variable yang ada itu kosong atau tidak, ada isinya apa gak

// 4. die() : ini untuk meberhentikan program kita, jadi ketika didalam baris program kita ketemu die maka program dibawahnya itu ga akan di eksekusi

// 5. sleep() : kalo ini untuk memberhentikan sementara, misalkan nanti kita kasih sleep 2 detik, begitu ketemu baris itu, programnya berhenti dulu 2 detik, setelah itu baru di jalankan lagi









?>