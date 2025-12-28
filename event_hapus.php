<?php
session_start();
require_once "database.php";

$idEvent = $_GET['id'];
$idGrup  = $_GET['g'];
$userLogin = $_SESSION['user'];

$obj = new database();
$event = $obj->getEventById($idEvent);

if (!$obj->cekPembuat($idGrup, $userLogin)) {
    echo "<script>
            alert('Anda bukan pemilik grup!');
            window.location.href = 'detailgrup_dosen.php?id=$idGrup';
          </script>";
    exit;
}

if ($obj->hapusEvent($idEvent)) {
    header("Location: detailgrup_dosen.php?id=" . $idGrup);
    exit;
} 
else {
    echo "<script>
            alert('Gagal menghapus event!');
          </script>";
}
?>
