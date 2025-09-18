<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <table>
            <tr>
                <td>TICKETING BUS</td>
            </tr>
            <tr>
                <td>Pilih kelas</td>
                <td>
                    <select name="kelas" id="">
                        <option value="Eksekutif">Eksekutif</option>
                        <option value="Bisnis">Bisnis</option>
                        <option value="Ekonomi">Ekonomi</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Pilih Jurusan</td>
                <td>
                    <input type="radio" name="jurusan" id="" value="1">Tasik - Jakarta
                    <input type="radio" name="jurusan" id="" value="2">Tasik - Bandung
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="Cek Harga" name="submit">
                </td>
            </tr>
            </table>  
    </form>

    <?php

    if(isset($_POST['submit'])){
        $kelas = $_POST['kelas'];
        $jurusan = $_POST['jurusan'];



        if($kelas == "Eksekutif"){
            if($jurusan == "1"){
                $harga = 200000;
                $diskon = $harga * 0.20;
                $total = $harga - $diskon;
            }elseif($jurusan == "2"){
                $harga = 80000;
                $diskon = $harga * 0.20;
                $total = $harga - $diskon;
            }else{
                echo "Tidak ada Harga";
            }
        }elseif($kelas == "Bisnis"){
            if($jurusan == "1"){
                $harga = 150000;
                $diskon = $harga * 0.20;
                $total = $harga - $diskon;
            }elseif($jurusan == "2"){
                $harga = 40000;
                $diskon = $harga * 0.20;
                $total = $harga - $diskon;
            }else{
                echo "Tidak ada Harga";
            }
        }elseif($kelas == "Ekonomi"){
            if($jurusan == "1"){
                $harga = 30000;
                $diskon = $harga * 0.20;
                $total = $harga - $diskon;
            }elseif($jurusan == "2"){
                $harga = 25000;
                $diskon = $harga * 0.20;
                $total = $harga - $diskon;
            }else{
                echo "Tidak ada Harga";
            }
        }
    }

    ?>
</body>
</html>
        