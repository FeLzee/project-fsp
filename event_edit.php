<?php
session_start();
require_once "database.php";

$idEvent = $_GET['id'];

$obj = new database();
$event = $obj->getEventById($idEvent);

$idGrup = $event['idgrup'];
$userLogin = $_SESSION['user'];

if (!$obj->cekPembuat($idGrup, $userLogin)) {
    echo "<script>
            alert('Anda bukan pemilik grup!');
            window.location.href = 'detailgrup_dosen.php?id=$idGrup';
          </script>";
    exit;
}

if (isset($_POST['submit'])) {
    $judul      = $_POST['judul'];
    $tanggal    = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $jenis      = $_POST['jenis'];
    $posterBaru = $_FILES['poster'];

    if ($obj->editEvent($idEvent, $judul, $tanggal, $keterangan, $jenis, $posterBaru)) {
        header("Location: detailgrup_dosen.php?id=$idGrup");
        exit;
    } 
    else {
        echo "Gagal mengedit event!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
</head>
<body>

<h2>Edit Event</h2>

<form action="" method="post" enctype="multipart/form-data">

    <label>Judul Event</label>
    <input type="text" name="judul" value="<?= $event['judul']; ?>" required><br><br>

    <label>Tanggal & Waktu</label>
    <input type="datetime-local" name="tanggal" value="<?= $event['tanggal']; ?>" required><br><br>

    <label>Keterangan</label>
    <textarea name="keterangan" required><?= $event['keterangan']; ?></textarea><br><br>

    <label>Jenis Event</label>
    <select name="jenis" required>
        <option value="publik" <?= $event['jenis']=="Publik" ? "selected" : "" ?>>Publik</option>
        <option value="privat" <?= $event['jenis']=="Privat" ? "selected" : "" ?>>Privat</option>
    </select><br><br>

    <label>Poster Event (opsional)</label>
    <input type="file" name="poster"><br><br>

    <button type="submit" name="submit">Update</button>
</form>

</body>
</html>
