<?php
if(isset($_GET['nis'])){
    include "koneksi.php";
    $nis = $_GET['nis'];
    $sql = "DELETE FROM siswa WHERE nis = $nis";
    $query = mysqli_query($koneksi, $sql);
    if ($query) {
        header("location: siswa.php");
    }else {
        echo "Data gagal dihapus";
    }
}else{
    echo "Not Found";
}