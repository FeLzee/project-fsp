<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen</title>
</head>
<body>
<?php
    require_once("database.php");
    $obj = new database();

    if(isset($_GET['npk'])){
        $npk = $_GET['npk'];
        $dosen = $obj->getDataDosen($npk)->fetch_assoc();
    } else {
        die("NPK tidak ditemukan!");
    }

   $fotoPath = "dosen/" . $dosen['npk'] . "." . $dosen['foto_extension'];


    echo "<h2>Form Edit Dosen</h2>";

    echo "<form method='POST' action='editdosen_proses.php' enctype='multipart/form-data'>";
    echo "    <input type='hidden' name='npk' value='".$dosen['npk']."'><br>";
    echo "    Nama : <input type='text' name='nama' value='".$dosen['nama']."' required><br>";
    echo "    Foto : <input type='file' name='foto' accept='image/*' ><br><br>";
    echo "    <br>Preview Foto Saat Ini: $fotoPath<br>";
     echo "    <img id='preview' src='" . $fotoPath . "' width='150' '><br><br>";
    echo "    <input type='submit' name='submit' value='Simpan'>";
    echo "</form>";

    $obj->closeCon();
    ?>
</body>
</html>
