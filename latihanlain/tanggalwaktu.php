<?php
date_default_timezone_set('Asia/Jakarta');

$bulan = [
    "January" => "Januari",
    "February" => "Februari",   
    "March" => "Maret",
    "April" => "April",
    "May" => "Mei",
    "June" => "Juni",
    "July" => "Juli",
    "August" => "Agustus",
    "September" => "September",
    "October" => "Oktober",
    "November" => "November",
    "December" => "Desember",
];
$hari = [
    "Sunday" => "Minggu",
    "Monday" => "Senin",
    "Tuesday" => "Selasa",
    "Wednesday" => "Rabu",
    "Thursday" => "Kamis",
    "Friday" => "Jumat",
    "Saturday" => "Sabtu",
];
                                                                                                                                                                                 
$tanggal1 = "26-09-2008";
$tanggal2 = "29-05-2009";

$tgl1 = date('d F Y', strtotime($tanggal1));
$arr_tgl1 = explode(" ", $tgl1);
$hasil1 = $hari[date('l', strtotime($tanggal1))] . ", " .
          $arr_tgl1[0] . " " . $bulan[$arr_tgl1[1]] . " " . $arr_tgl1[2];

$tgl2 = date('d F Y', strtotime($tanggal2));
$arr_tgl2 = explode(" ", $tgl2);
$hasil2 = $hari[date('l', strtotime($tanggal2))] . ", " .
          $arr_tgl2[0] . " " . $bulan[$arr_tgl2[1]] . " " . $arr_tgl2[2];

echo $hasil1 . "<br>";
echo $hasil2;
?>
