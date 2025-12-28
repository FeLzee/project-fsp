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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Grup</title>
    <link rel="stylesheet" href="css/event.css">
</head>
<body>

<?php 
if ($msg):
    echo "<script>alert('$msg');
        window.location = 'home_dosen.php'; 
        </script>";
endif; 
?>

<div class="header">
    <h2>Buat Grup Baru</h2>
    <a href="home_dosen.php" class="btn">← Back</a>
</div>

<div class="container">
    <form method="post">
        <div class="form-group">
            <label>Nama Grup</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" required></textarea>
        </div>

        <div class="form-group">
            <label>Jenis Grup</label>
            <select name="jenis" required>
                <option value="Publik">Publik</option>
                <option value="Privat">Privat</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn">Buat Grup</button>
    </form>
</div>

</body>
</html>
