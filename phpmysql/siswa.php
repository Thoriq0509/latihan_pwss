<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>siswa</title>
</head>
<body>
    <form action="" method="get">
        <input type="search" name="cari" id="">
        <input type="submit" value="cari">
    </form>
    <br>
    <a href="create_siswa.php"><button>Tambah Siswa</button></a>
    <br>
    <br>
    <table border="1">
        <tr>
            <th>NO</th>
            <th>NIS</th>
            <th>NAMA</th>
            <th>JENIS KELAMIN   
            <th>ALAMAT</th>
            <th>NO HP</th>
            <th>AKSI</th>
        </tr>
        <?php
        include "koneksi.php";
        if(isset($_GET['cari'])){
            $cari = mysqli_real_escape_string($koneksi,$_GET['cari']);
            $sql = "SELECT*FROM siswa WHERE nis='$cari' or nama = '$cari'"; 
        }else{
            $sql = "SELECT*FROM siswa";
        }
        $query = mysqli_query($koneksi,$sql);
        $no = 1;
        while($data = mysqli_fetch_assoc($query)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $data['nis'] ?></td>
                <td><?= $data['nama'] ?></td>
                <td><?= $data['jk'] == 'L' ? 'Laki-Laki' : 'Perempuan' ?></td>
                <td><?= $data['alamat'] ?></td>
                <td><?= $data['nohp'] ?></td>
                <td>
                    <a href="delete-siswa.php?nis=<?=$data['nis']?>">
                        <button>Hapus</button>
                    </a>
                    <a href="edit-siswa.php?nis=<?=$data['nis']?>">
                        <button>Edit</button>
                    </a>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
</body>
</html>