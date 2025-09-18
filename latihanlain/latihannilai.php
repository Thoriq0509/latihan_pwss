<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORMAT NILAI</title>
    <link rel="icon" href="image/faiz.jpeg ">
</head>
<body>
    <form action="" method="post">
        <table>
            <tr>
                <td>INPUT NILAI</td>
                
            </tr>
            <tr>
                <td>Nama :</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Kelas :</td>
                <td>
                    <select name="kelas" required>
                        <option value="XI RPL 1">XI RPL 1</option>
                        <option value="XI RPL 2">XI RPL 2</option>
                        <option value="XI TJKT 1">XI TJKT 1</option>
                        <option value="XI TJKT 2">XI TJKT 2</option>
                        <option value="XI TJKT 3">XI TJKT 3</option>
                        <option value="XI TSM">XI TSM</option>
                        <option value="XI TKR 1">XI TKR 1</option>
                        <option value="XI TKR 2">XI TKR 2</option>
                        <option value="XI DPIB">XI DPIB</option>
                        <option value="XI DKV 1">XI DKV 1</option>
                        <option value="XI DKV 2">XI DKV 2</option>
                        <option value="XI TE STI">XI TE STI</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Absen :</td>
                <td><input type="number" name="absen" min="0" max="100" required></td>
            </tr>
            <tr>
                <td>Tugas :</td>
                <td><input type="number" name="tugas" min="0" max="100" required></td>
            </tr>
            <tr>
                <td>UTS :</td>
                <td><input type="number" name="uts" min="0" max="100" required></td>
            </tr>
            <tr>
                <td>UAS :</td>
                <td><input type="number" name="uas" min="0" max="100" required></td>
            </tr>
            <tr> 
                <td><input type="submit" value="KIRIM" name="submit"></td>
                <td><input type="reset" value="RESET" name="reset"></td>
            </tr>
        </table>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $absen = $_POST['absen'];
        $tugas = $_POST['tugas'];
        $uts = $_POST['uts'];
        $uas = $_POST['uas'];

        $totalnilai = ($absen * 0.10) + ($tugas * 0.20) + ($uts * 0.30) + ($uas * 0.40);

        if ($totalnilai >= 90 && $totalnilai <= 100) {
            $grade = 'A';
        } elseif ($totalnilai >= 80) {
            $grade = 'B';
        } elseif ($totalnilai >= 70) {
            $grade = 'C';
        } elseif ($totalnilai >= 60) {
            $grade = 'D';
        } else {
            $grade = 'E';
        }

        echo "<hr>";
        echo "Siswa yang bernama <strong>$nama</strong> kelas <strong>$kelas</strong> dengan total nilai <strong>$totalnilai</strong> mendapatkan grade <strong>$grade</strong>";
    }
    ?>

</body>
</html>