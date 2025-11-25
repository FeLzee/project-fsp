<?php
session_start();
require_once "database.php";

$grup_id = $_GET['g'];   // ID grup
$uname   = "s" . $_GET['nrp']; // username sNRP

$obj = new database();

$hasil = $obj->tambahMember($grup_id, $uname);

if ($hasil) {
    header("Location: grup_detail.php?id=" . $grup_id . "&msg=berhasil");
} 
else {
    echo "Gagal menambahkan member!";
}
