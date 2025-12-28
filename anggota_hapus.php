<?php
session_start();
require_once "database.php";

$idGrup = $_GET['g'];
$idMember = $_GET['id'];

$cekLogin = $_SESSION['user'];

$obj = new database();


if (!$obj->cekPembuat($idGrup, $cekLogin)) {
    echo "<script>
            alert('Anda tidak punya izin untuk menghapus anggota grup!');
            window.location.href = 'detailgrup_dosen.php?id=$idGrup';
          </script>";
    exit;
}

if ($obj->hapusMember($idGrup, $idMember)) {
    echo "<script>
            alert('Member berhasil dihapus!');
            window.location.href = 'detailgrup_dosen.php?id=$idGrup';
          </script>";
    exit;
} 
else {
    echo "<script>
            alert('Gagal kick member!');
            window.location.href = 'detailgrup_dosen.php?id=$idGrup';
          </script>";
    exit;
}
?>
