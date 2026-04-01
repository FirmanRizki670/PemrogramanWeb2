<?php

$bulan = 8;
$tanggal = 4;
$angka = 20;

for ($i = 1; $i <= 31; $i++ ) {
    switch ($i) {
        case $tanggal:
            echo "Tanggal lahir saya : $i <br>";
            break;
        case $bulan:
            echo "Bulan lahir saya : $i <br>";
            break;
        case $angka:
            echo "Angka favorit saya : $i <br>";
            break;
        default:
            echo "Angka : $i <br>";
    }
}

?>