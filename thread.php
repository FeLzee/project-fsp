<?php
require_once("koneksi.php");

class thread extends koneksi{
    public function __construct(){
        parent::__construct(); //MEMANGGIL CONSTRUCTOR KONEKSI
    }

    // Ambil semua thread berdasarkan group
    public function getThreadByGroup($idgrup) {

        $sql = "SELECT t.*, a.username FROM thread t JOIN akun a ON t.username_pembuat=a.username
                WHERE t.idgrup=? ORDER BY t.tanggal_pembuatan DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // Tambah thread baru
    public function tambahThread($idgrup, $username) {
        $sql = "INSERT INTO thread (username_pembuat, idgrup, tanggal_pembuatan, status)
                VALUES (?, ?, NOW(), 'OPEN')";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("si", $username, $idgrup);
        $result = $stmt->execute();
        return $result;
    }

    // Tutup thread (CLOSE) hanya pembuat yang boleh
    public function tutupThread($idthread, $username) {
        $sql = "UPDATE thread SET status = 'CLOSE' WHERE idthread=? AND username_pembuat=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("is", $idthread, $username);
        $result = $stmt->execute();
        return $result;
    }

    // Ambil 1 thread (untuk validasi)
    public function getThreadById($idthread) {
        $sql = "SELECT * FROM thread WHERE idthread=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }

    // Hapus thread
    public function hapusThread($idThread){
        $sql = "DELETE FROM thread WHERE idthread=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idThread);
        $result = $stmt->execute();
        return $result;
    }

    // Ambil chat secara realltime
    public function getChatRealtime($idThread) {   
        $sql = "SELECT idchat, username_pembuat, isi, tanggal_pembuatan
                FROM chat WHERE idthread=? ORDER BY tanggal_pembuatan ASC";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idThread);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }


    // Kirim chatt
    public function kirimChat($idThread, $username, $isi) {
        $sql = "INSERT INTO chat (idthread, username_pembuat, isi, tanggal_pembuatan)
                VALUES (?, ?, ?, NOW())";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("iss", $idThread, $username, $isi);
        $result = $stmt->execute();
        return $result;
    }    

}
