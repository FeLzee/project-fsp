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

    $npk  = $_POST['npk'];
    $nama = $_POST['nama'];
    $ext  = null;

    if (!empty($_FILES['foto']['tmp_name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $dst = "dosen/$npk.$ext";
        move_uploaded_file($_FILES['foto']['tmp_name'], $dst);
    }

    $stmt = $obj->editDataDosen($npk, $nama, $ext);

    if ($stmt->affected_rows > 0) {
        echo "Edit Data Dosen dgn NPK <$npk> Sukses.";
    } else {
        echo "Edit Data Dosen dgn NPK <$npk> Gagal.";
    }

    $obj->closeCon();
    ?>
    <br>
    <a href="listdosen.php">Back to List</a>
</body>
</html>
