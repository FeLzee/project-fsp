<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['user'])) {
    header("location: login.php");
}

$idGrup = $_GET['id'];
$username = $_SESSION['user'];

$obj = new database();

if ($obj->hapusMember($idGrup, $username)) {
    echo "<script> alert('Berhasil keluar dari grup');
                window.location.href = 'home_mhs.php';
          </script>";
    exit;
} 
else {
    echo "Gagal keluar dari grup. Silakan coba lagi.";
}
?>
