<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
</head>
<body>
<?php
if (!isset($_GET['nis'])) {
    header('location:siswa.php');
    exit;
}
    include "koneksi.php";

    if (isset($_POST['submit'])) {
    $nis    = mysqli_real_escape_string($koneksi, $_POST['nis']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jk     = mysqli_real_escape_string($koneksi, $_POST['jk']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $nohp   = mysqli_real_escape_string($koneksi, $_POST['nohp']);

    $sql_update = "UPDATE siswa SET 
                    nama='$nama', 
                    jk='$jk', 
                    alamat='$alamat', 
                    nohp='$nohp' 
                   WHERE nis='$nis'";
    $update = mysqli_query($koneksi, $sql_update);
    }

    $nis = $_GET['nis'];
    $sql = "SELECT * FROM siswa WHERE nis = '$nis'";
    $query = mysqli_query($koneksi, $sql);
    $data = mysqli_fetch_assoc($query);
    ?>

    <form action="" method="post">
        <table>
            <tr>
                <th>EDIT SISWA</th> 
            </tr>
            <tr>
                <td>NIS</td>
                <td><input type="text" name="nis" value="<?= $data['nis'] ?>" ></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?= $data['nama'] ?>"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    <input type="radio" name="jk" value="L" <?= ($data['jk'] == 'L') ? 'checked' : '' ?>> Laki-laki
                    <input type="radio" name="jk" value="P" <?= ($data['jk'] == 'P') ? 'checked' : '' ?>> Perempuan
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><textarea name="alamat"><?= $data['alamat'] ?></textarea></td>
            </tr>
            <tr>
                <td>No Hp</td>
                <td><input type="text" name="nohp" value="<?= $data['nohp'] ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="UPDATE" name="submit"></td>
            </tr>
        </table>
    </form>
        <?php
        if(isset($_POST['submit'])){
            if($query){
                echo "Data berhasil diupdate!";
                echo "<br>"
                ?>
                <a href="siswa.php"><button>Lihat Data Siswa</button></a>
                <?php
            }
    }
?>

</body>
</html>
