<?php
require_once("database.php");
$obj = new database();

if(isset($_GET['npk'])){
    $npk = $_GET['npk'];

    $stmt = $obj->hapusDataDosen($npk);

    if($stmt->affected_rows > 0){
        //KALO DATA DOSEN DI HAPUS, HAPUS JUGA FILE FOTO YANG DI LOCAL
        $exts = ["jpg","jpeg","png"];
        foreach($exts as $ext){
            $foto = "dosen/$npk.$ext";
            if(file_exists($foto)){
                unlink($foto);
            }
        }

        //SEKALIAN HAPUS DATA AKUN DI TABEL AKUN
        $hapusAkun = $obj->hapusAkunDosen($npk);

        echo "Data dosen berhasil dihapus.<br><a href='listdosen.php'>Kembali</a>";
    } 
    else {
        echo "Data dosen gagal dihapus.<br><a href='listdosen.php'>Kembali</a>";
    }
} else {
    echo "NPK tidak ditemukan!";
}

$obj->closeCon();
?>
