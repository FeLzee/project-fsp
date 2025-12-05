<?php
session_start();
require_once "database.php";

$idGrup = $_GET['id'];
$userLogin = $_SESSION['user'];

$obj = new database();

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
    $poster     = $_FILES['poster'];

    if ($obj->tambahEvent($idGrup, $judul, $tanggal, $keterangan, $jenis, $poster)) {
        header("Location: detailgrup_dosen.php?id=" . $idGrup);
        exit;
    } 
    else {
        echo "Gagal menambahkan event!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Event</title>
</head>
<body>

<h2>Tambah Event Baru</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Judul Event</label>
    <input type="text" name="judul" required><br><br>

    <label>Tanggal & Waktu</label>
    <input type="datetime-local" name="tanggal" required><br><br>

    <label>Keterangan</label>
    <textarea name="keterangan"></textarea><br><br>

    <label>Jenis Event</label>
    <select name="jenis" required>
        <option value="Publik">Publik</option>
        <option value="Privat">Privat</option>
    </select><br><br>

    <label>Poster Event (opsional)</label>
    <input type="file" name="poster" accept=".jpg,.jpeg,.png"><br>

    <br>
    <button type="submit" name="submit" class="btn">Simpan</button>

</form>

</body>
</html>
