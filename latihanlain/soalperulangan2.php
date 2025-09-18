<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table, td {
            border: 1px solid black;
            border-collapse: collapse;
            text-align: center;
            padding: 5px;
        }
    </style>
</head>
<body>
    <h3>INPUT PESERTA UPACARA</h3>
    <form action="" method="post">
        Jumlah Siswa: <input type="number" name="siswa" id="siswa"><br><br>
        Jumlah Baris: <input type="number" name="baris" id="baris"><br><br>
        Jumlah Kolom: <input type="number" name="kolom" id="kolom"><br><br>
        <input type="submit" name="submit" value="Proses">
    </form>
    <br>

    <?php
    if (isset($_POST['submit'])) {
        $siswa = $_POST['siswa'];
        $baris = $_POST['baris'];
        $kolom = $_POST['kolom'];

        echo "Jumlah Siswa: $siswa<br>";
        echo "Jumlah Baris: $baris<br>";
        echo "Jumlah Kolom: $kolom<br><br>";

        echo "<table>";
        $no = 1;
        for ($i = 1; $i <= $baris; $i++) {
            echo "<tr>";
            for ($j = 1; $j <= $kolom; $j++) {
                if ($no <= $siswa) {
                    echo "<td>$no</td>";
                    $no++;
                } else {
                    echo "<td>-</td>";
                }
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
</body>
</html>