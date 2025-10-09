<?php
require_once("database.php");

$npk   = $_POST['npk'];
$password = $_POST['password'];
$nama  = $_POST['nama'];
$ext = "";

// CEK ADA YANG DIUPLOAD KAGA
if (!empty($_FILES['foto']['tmp_name'])) {
    $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
}

$obj = new database();

//TAMBAH DATA
$tambahData = $obj->tambahDataDosen($npk, $nama, $ext); 

if ($tambahData) {
    if ($ext != "") {
            $dst = "dosen/$npk.$ext";
            move_uploaded_file($_FILES['foto']['tmp_name'], $dst);
        }
        echo "Tambah Data Sukses.";
    } 
    else {
        echo "Tambah Data Gagal.";
}

//$hash = password_hash($password, PASSWORD_DEFAULT);
$tambahAkun = $obj->tambahAkunDosen($password, $npk);

if ($tambahAkun) {
    echo "<br>Tambah Akun Sukses.";
} else {
    echo "<br>Gagal membuat akun.";
}

$obj->closeCon();
?>
<br><a href="listdosen.php">Kembali ke Daftar Dosen</a>
