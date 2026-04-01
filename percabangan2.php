<?php

//Contoh variabel pada php

$nama = "Rizki";
$nilai = 80;

if ($nilai > 100) {
    $pesan = "Maaf $nama, Nilai tidak boleh lebih dari 100";
} elseif ($nilai >= 90 and $nilai <= 100) {
    $pesan = "Selamat $nama, Nilai anda A";
} elseif ($nilai >= 80) {
    $pesan = "Selamat $nama, Nilai anda B";
} elseif ($nilai >= 70) {
    $pesan = "Selamat $nama, Nilai anda C";
} elseif ($nilai >= 60) {
    $pesan = "Maaf $nama, Nilai anda D";
} elseif ($nilai >= 0) {
    $pesan = "Maaf $nama, Nilai anda E";
} else {
    $pesan = "Maaf $nama, Nilai tidak valid";
}

echo "$pesan";

?>