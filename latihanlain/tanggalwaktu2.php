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

     echo date('d-m-Y');
     
        echo "<br>";
     $tanggal = "17-08-1945";
     echo date('l, d F Y', strtotime($tanggal));

        echo "<br>";
     echo date('Y-m-d', strtotime("+6 days", strtotime($tanggal)));

        echo "<br>";
    echo date('d F Y', strtotime($tanggal));

        echo "<br>";
    $tgl = date('d F Y', strtotime($tanggal));
    $arr_tgl = explode(" ", $tgl);
    echo $arr_tgl[0] . " " . $bulan[$arr_tgl[1]] . " " . $arr_tgl[2];

        echo "<br>";
    echo $hari[date('l', strtotime($tanggal))] . ", " . $arr_tgl[0] . " " . $bulan[$arr_tgl[1]] . " " . $arr_tgl[2];
