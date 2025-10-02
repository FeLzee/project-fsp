<?php
require_once("database.php");

$nrp      = $_POST['nrp'];
$nama     = $_POST['nama'];
$gender   = $_POST['gender'];
$tgl      = $_POST['tanggal_lahir'];
$angkatan = $_POST['angkatan'];
$ext      = "";

// CEK ADA YANG DIUPLOAD KAGA
if (!empty($_FILES['foto']['tmp_name'])) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
}

$obj = new database();

// TAMBAH DATA
$tambahData = $obj->tambahDataMahasiswa($nrp, $nama, $gender, $tgl, $angkatan, $ext);

if ($tambahData) {
    if ($ext != "") {
        $dst = "mahasiswa/$nrp.$ext";
        move_uploaded_file($_FILES['foto']['tmp_name'], $dst);
    }
    echo "Tambah Data Sukses.";
} 
else {
    echo "Tambah Data Gagal.";
}

$obj->closeCon();
?>
<br><a href="listmahasiswa.php">Kembali ke Daftar Mahasiswa</a>
