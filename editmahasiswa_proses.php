<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dosen Proses</title>
</head>
<body>
    <?php
    require_once("database.php");

    $obj = new database();

    $nrp       = $_POST['nrp'];
    $nama      = $_POST['nama'];
    $gender    = $_POST['gender'];
    $tgl       = $_POST['tanggal_lahir'];
    $angkatan  = $_POST['angkatan'];
    $ext       = null;

    if (!empty($_FILES['foto']['tmp_name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $dst = "mahasiswa/$nrp.$ext";
        move_uploaded_file($_FILES['foto']['tmp_name'], $dst);
    }

    $stmt = $obj->editDataMahasiswa($nrp, $nama, $gender, $tgl, $angkatan, $ext);

    if ($stmt) {
        echo "Edit Data Mahasiswa dgn NRP <$nrp> Sukses.";
    } 
    else {
        echo "Edit Data Mahasiswa dgn NRP <$nrp> Gagal.";
    }

    $obj->closeCon();
    ?>
    <br>
    <a href="listmahasiswa.php">Back to List</a>
</body>
</html>
