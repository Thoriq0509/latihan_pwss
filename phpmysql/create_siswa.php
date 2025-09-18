<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Siswa</title>
</head>
<body>
    <form action="" method="post">
        <table>
            <tr>
                <th>CREATE SISWA</th> 
            </tr>
            <tr>
                <td>NIS</td>
                <td><input type="text" name="nis" id=""></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" id=""></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    <input type="radio" name="jk" id="" value="L">Laki-laki
                    <input type="radio" name="jk" id="" value="P">Perempuan
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" id=""></td>
            </tr>
            <tr>
                <td>No Hp</td>
                <td><input type="text" name="nohp" id=""></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="SIMPAN" name="submit"></td>
            </tr>
        </table>
    </form>
    <?php
    include 'koneksi.php';
    if (isset($_POST['submit'])) {
        $nis = $_POST['nis'];
        $nama = $_POST['nama'];
        $jk = $_POST['jk'];
        $alamat = $_POST['alamat'];
        $nohp = $_POST['nohp'];
        $sql = "INSERT INTO siswa (nis, nama, jk, alamat, nohp) VALUES ('$nis', '$nama', '$jk', '$alamat', '$nohp')";
        $query = mysqli_query($koneksi, $sql);
        if ($query) {
            echo "Data berhasil disimpan"; 
            echo "<br>";
            echo "<a href='siswa.php'>Lihat Data</a>";}
        else {
            echo "Data gagal disimpan";
        }
    }
    ?>
</body>
</html>