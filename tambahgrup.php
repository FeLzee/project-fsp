<?php
session_start();
require_once("database.php");

$obj = new database();

$username = $_SESSION['user'];
$msg = "";

// Jika form submit
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $jenis = $_POST['jenis'];

    $kode = $obj->tambahGrup($nama, $deskripsi, $jenis,  $username);
    if ($kode) {
        $msg = "Grup berhasil dibuat! Kode Grup: $kode";
    } 
    else {
        $msg = "Gagal membuat grup!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buat Grup</title>
    <script type="text/javascript" src="js/jquery-3.5.1.min.js"></script>
</head>
<body>

<?php 
if ($msg):
    echo "<script>alert('$msg');
        window.location = 'home_dosen.php'; 
        </script>";
endif; 
?>

<h2>Buat Grup Baru</h2>
<form method="post">
    Nama Grup: <br>
    <input type="text" name="nama" required><br><br>

    Deskripsi: <br>
    <textarea name="deskripsi" required></textarea><br><br>

    Jenis: <br>
    <select name="jenis">
        <option value="Publik">Publik</option>
        <option value="Privat">Privat</option>
    </select><br><br>

    <button type="submit" name="simpan">Buat Grup</button>
</form>

</body>
</html>
