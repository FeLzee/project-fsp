<?php
    require_once("database.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Data Dosen</title>
</head>
<body>
    <h2>Daftar Dosen</h2>
    <?php
        $obj = new database();
        $result = $obj->getAllDataDosen();

        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>NPK</th>
                <th>Nama</th>
                <th>Foto</th>
                <th>Aksi</th>
              </tr>";

        while($row = $result->fetch_assoc()){
            $npk = $row['npk'];
            $nama = $row['nama'];
            $ext = $row['foto_extension'];
            $foto = "dosen/$npk.$ext";

            echo "<tr>";
            echo "<td>$npk</td>";
            echo "<td>$nama</td>";
            echo "<td><img src='$foto' width='60'></td>";
            echo "<td>
                    <a href='editdosen.php?npk=$npk'>Edit</a> | 
                    <a href='hapusdosen.php?npk=$npk'>Hapus</a></td>";
            echo "</tr>";
        }
        echo "</table>";

        $obj->closeCon();
    ?>
    <br>
    <a href="tambahdosen.php">Tambah Dosen</a><br><br>
    <a href="index.php">
        <button type="button">Kembali ke Dashboard</button>
    </a>
</body>
</html>