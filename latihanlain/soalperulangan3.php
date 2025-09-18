<?php
$jumlah_peserta = 50000;
$lebar_lapangan = 700;

$baris = $jumlah_peserta / $lebar_lapangan;
$kolom = $jumlah_peserta / $baris;

for ($i=0; $i < $baris; $i++){
    for ($a =0; $a < $kolom; $a++){
        echo "X";
    }
    echo "<br>";
}
?>