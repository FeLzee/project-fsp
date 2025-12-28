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
        echo "<script>
            alert('Gagal mengedit event!');
          </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <link rel="stylesheet" href="css/event.css">
</head>
<body>

<div class="header">
    <h2>Edit Event</h2>
    <a href="detailgrup_dosen.php?id=<?= $idGrup ?>" class="btn">← Back</a>
</div>


<div class="container">
<form method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Judul Event</label>
        <input type="text" name="judul" value="<?= $event['judul']; ?>" required>
    </div>

    <div class="form-group">
        <label>Tanggal & Waktu</label>
        <input type="datetime-local" name="tanggal"
               value="<?= date('Y-m-d\TH:i', strtotime($event['tanggal'])) ?>" required>
    </div>

    <div class="form-group">
        <label>Keterangan</label>
        <textarea name="keterangan" required><?= $event['keterangan']; ?></textarea>
    </div>

    <div class="form-group">
        <label>Jenis Event</label>
        <select name="jenis" required>
            <option value="Publik" <?= $event['jenis']=="Publik" ? "selected" : "" ?>>Publik</option>
            <option value="Privat" <?= $event['jenis']=="Privat" ? "selected" : "" ?>>Privat</option>
        </select>
    </div>

    <div class="form-group">
        <label>Poster Event (opsional)</label>
        <input type="file" name="poster" accept=".jpg,.jpeg,.png">
    </div>

    <button type="submit" name="submit" class="btn">Update</button>
</form>
</div>

</body>
</html>
