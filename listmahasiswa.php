<?php
    require_once("database.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Data Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <?php
        $obj = new database();
        $result = $obj->getAllDataMahasiswa();

        echo "<table border='1' cellpadding='5'>";
        echo "<tr>
                <th>NRP</th>
                <th>Nama</th>
                <th>Gender</th>
                <th>Tanggal Lahir</th>
                <th>Angkatan</th>
                <th>Foto</th>
                <th>Aksi</th>
              </tr>";

        while($row = $result->fetch_assoc()) {
            $nrp = $row['nrp'];
            $nama = $row['nama'];
            $gender = $row['gender'];
            $tgl = $row['tanggal_lahir'];
            $angkatan = $row['angkatan'];
            $ext = $row['foto_extention'];
            $foto = "mahasiswa/$nrp.$ext";

            echo "<tr>";
            echo "<td>$nrp</td>";
            echo "<td>$nama</td>";
            echo "<td>$gender</td>";
            echo "<td>$tgl</td>";
            echo "<td>$angkatan</td>";
            echo "<td>";
            if(!empty($ext)) {
                echo "<img src='$foto' width='60'>";
            }
            echo "</td>";
            echo "<td>
                <a href='editmahasiswa.php?nrp=$nrp'>Edit</a> | 
                <a href='hapusmahasiswa.php?nrp=$nrp'>Hapus</a></td>";
            echo "</tr>";
        }
        echo "</table>";

        $obj->closeCon();
    ?>
    <br>
    <a href="tambahmahasiswa.php">Tambah Mahasiswa</a><br><br>
    <a href="index.php">
        <button type="button">Kembali ke Dashboard</button>
    </a>
</body>
</html>