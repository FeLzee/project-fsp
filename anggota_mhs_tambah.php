<?php
require_once "database.php";

$grup_id = $_GET['g'];   // ID grup
$uname   = "s" . $_GET['nrp']; // username sNRP


$obj = new database();

$hasil = $obj->tambahMember($grup_id, $uname);

if ($hasil) {
    header("Location: detailgrup_dosen.php?id=" . $grup_id);
} 
else {
    echo "<script>
            alert('Gagal menambahkan member!');
            window.location.href = 'detailgrup_dosen.php?id=$grup_id';
          </script>";
}
