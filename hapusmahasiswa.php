<?php
require_once("database.php");
$obj = new database();

if(isset($_GET['nrp'])){
    $nrp = $_GET['nrp'];

    $stmt = $obj->hapusDataMahasiswa($nrp);

    if($stmt->affected_rows > 0){
        //KALO DATA MAHASISWA DI HAPUS, HAPUS JUGA FILE FOTO YANG DI LOCAL
        $exts = ["jpg","jpeg","png"];
        foreach($exts as $ext){
            $foto = "mahasiswa/$nrp.$ext";
            if(file_exists($foto)){
                unlink($foto);
            }
        }
        
        //SEKALIAN HAPUS DATA AKUN DI TABEL AKUN
        $hapusAkun = $obj->hapusAkunMahasiswa($nrp);

        echo "Data mahasiswa berhasil dihapus.<br><a href='listmahasiswa.php'>Kembali</a>";
    } 
    else {
        echo "Data mahasiswa gagal dihapus.<br><a href='listmahasiswa.php'>Kembali</a>";
    }
} else {
    echo "NRP tidak ditemukan!";
}

$obj->closeCon();
?>
