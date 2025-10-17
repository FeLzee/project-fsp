<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
</head>
<body>
<?php
    require_once("database.php");
    $obj = new database();

    if(isset($_GET['nrp'])){
        $nrp = $_GET['nrp'];
        $mhs = $obj->getDataMahasiswa($nrp)->fetch_assoc();
    } else {
        die("NRP tidak ditemukan!");
    }

 $fotoPath = "mahasiswa/" . $mhs['nrp'] . "." . $mhs['foto_extention'];

    echo "<h2>Form Edit Mahasiswa</h2>";

    echo "<form method='POST' action='editmahasiswa_proses.php' enctype='multipart/form-data'>";
    echo "    <input type='hidden' name='nrp' value='".$mhs['nrp']."'><br>";
    echo "    Nama : <input type='text' name='nama' value='".$mhs['nama']."' required><br>";
    echo "    Gender : 
                <select name='gender'>
                    <option value='Pria' ".($mhs['gender']=="Pria"?"selected":"").">Pria</option>
                    <option value='Wanita' ".($mhs['gender']=="Wanita"?"selected":"").">Wanita</option>
                </select><br>";
    echo "    Tanggal Lahir : <input type='date' name='tanggal_lahir' value='".$mhs['tanggal_lahir']."' required><br>";
    echo "    Angkatan : <input type='number' name='angkatan' value='".$mhs['angkatan']."' required><br>";
    echo "    Foto : <input type='file' name='foto'><br>";
    echo "    <br>Preview Foto Saat Ini: $fotoPath<br>";
     echo "    <img id='preview' src='" . $fotoPath . "' width='150' '><br><br>";
    echo "    <br><input type='submit' name='submit' value='Simpan'>";
    echo "</form>";

    $obj->closeCon();
    ?>
</body>
</html>
